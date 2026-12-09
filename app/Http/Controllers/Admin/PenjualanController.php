<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $penjualan = Penjualan::with('user')
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status_penjualan', $status);
            })
            ->latest('tanggal_penjualan')
            ->get();

        return view('admin.penjualan.index', compact('penjualan', 'search', 'status'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'detailPenjualan.produk']);
        return view('admin.penjualan.show', compact('penjualan'));
    }

    public function updateStatus(Request $request, Penjualan $penjualan)
    {
        $data = $request->validate([
            'status_penjualan' => 'required|in:Diproses,Selesai,Dibatalkan',
        ]);

        $penjualan->update($data);

        return redirect()->route('admin.penjualan.show', $penjualan->id)
            ->with('success', 'Status penjualan berhasil diperbarui.');
    }
}
