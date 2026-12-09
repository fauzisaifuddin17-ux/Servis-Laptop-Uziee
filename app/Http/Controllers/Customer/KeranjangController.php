<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($item) => $item['harga'] * $item['jumlah']);

        return view('customer.keranjang', compact('keranjang', 'total'));
    }

    public function tambah(Produk $produk)
    {
        if ($produk->status_produk !== 'aktif' || $produk->stok < 1) {
            return back()->with('error', 'Produk tidak tersedia atau stok habis.');
        }

        $keranjang = session('keranjang', []);
        $jumlahSekarang = isset($keranjang[$produk->id]) ? $keranjang[$produk->id]['jumlah'] : 0;

        if ($jumlahSekarang + 1 > $produk->stok) {
            return back()->with('error', 'Jumlah di keranjang melebihi stok tersedia (' . $produk->stok . ').');
        }

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['jumlah'] += 1;
        } else {
            $keranjang[$produk->id] = [
                'id'          => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga'       => $produk->harga,
                'gambar'      => $produk->gambar,
                'jumlah'      => 1,
            ];
        }

        session(['keranjang' => $keranjang]);

        return redirect()->route('customer.keranjang.index')
            ->with('success', $produk->nama_produk . ' ditambahkan ke keranjang.');
    }

    public function updateJumlah(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        $keranjang = session('keranjang', []);
        if (! isset($keranjang[$produk->id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Stok tidak mencukupi. Maksimal: ' . $produk->stok);
        }

        $keranjang[$produk->id]['jumlah'] = (int) $request->jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            DB::transaction(function () use ($keranjang) {
                $totalHarga = 0;

                // 1. Cek stok hela
                foreach ($keranjang as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item['id']);
                    if ($produk->stok < $item['jumlah']) {
                        throw new \Exception("Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok}).");
                    }
                    $totalHarga += $produk->harga * $item['jumlah'];
                }

                // 2. Simpan nota induk ke tabel penjualan
                $penjualan = Penjualan::create([
                    'user_id'           => Auth::id(),
                    'tanggal_penjualan' => now(),
                    'total_harga'       => $totalHarga,
                    'status_penjualan'  => 'Diproses',
                ]);

                // 3. Simpan rincian ke detail_penjualan & kurangi stok produk
                foreach ($keranjang as $item) {
                    $produk = Produk::findOrFail($item['id']);
                    $subtotal = $produk->harga * $item['jumlah'];

                    DetailPenjualan::create([
                        'penjualan_id' => $penjualan->id,
                        'produk_id'    => $produk->id,
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $produk->harga,
                        'subtotal'     => $subtotal,
                    ]);

                    $produk->decrement('stok', $item['jumlah']);
                }

                // 4. Kosongkan session keranjang
                session()->forget('keranjang');
            });

            return redirect()->route('customer.pesanan.index')
                ->with('success', 'Checkout berhasil! Pesanan Anda sedang diproses.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function riwayatPesanan()
    {
        $pesanan = Penjualan::with('detailPenjualan.produk')
            ->where('user_id', Auth::id())
            ->latest('tanggal_penjualan')
            ->get();

        return view('customer.pesanan', compact('pesanan'));
    }
}