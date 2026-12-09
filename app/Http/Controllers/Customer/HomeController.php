<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $produkTerbaru = Produk::where('status_produk', 'aktif')->latest()->get();

        return view('customer.home', compact('produkTerbaru'));
    }

    public function katalog(Request $request)
    {
        $search = $request->query('search');

        $produk = Produk::where('status_produk', 'aktif')
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('customer.katalog', compact('produk', 'search'));
    }
}