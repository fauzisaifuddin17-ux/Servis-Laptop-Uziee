<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Servis;


class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $stokHabis = Produk::where('stok', 0)->count();
        $servisMenunggu = Servis::where('status_servis', 'Menunggu Konfirmasi')->count();
        $totalPenjualan = Penjualan::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'stokHabis',
            'servisMenunggu',
            'totalPenjualan'
        ));
    }
}
