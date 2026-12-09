<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $produk = Produk::when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.produk.index', compact('produk', 'search'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk'   => 'required|string|max:150',
            'harga'         => 'required|integer|min:0',
            'stok'          => 'required|integer|min:0',
            'status_produk' => 'required|in:aktif,tidak_aktif',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk'   => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
            'harga'         => 'required|integer|min:0',
            'stok'          => 'required|integer|min:0',
            'status_produk' => 'required|in:aktif,tidak_aktif',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        try {
            $gambar = $produk->gambar;
            $produk->delete();

            if ($gambar && Storage::disk('public')->exists($gambar)) {
                Storage::disk('public')->delete($gambar);
            }

            return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.produk.index')->with('error', 'Produk tidak bisa dihapus karena sudah ada di riwayat penjualan.');
        }
    }
}