<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServisController extends Controller
{
    public function index()
    {
        $servis = Servis::where('user_id', Auth::id())
            ->latest('tanggal_pengajuan')
            ->get();

        return view('customer.servis.index', compact('servis'));
    }

    public function create()
    {
        return view('customer.servis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'merk_laptop' => 'required|string|max:100',
            'keluhan'     => 'required|string',
        ], [
            'merk_laptop.required' => 'Merek laptop wajib diisi.',
            'keluhan.required'     => 'Keluhan kerusakan wajib diisi.',
        ]);

        Servis::create([
            'user_id'           => Auth::id(),
            'merk_laptop'       => $data['merk_laptop'],
            'keluhan'           => $data['keluhan'],
            'tanggal_pengajuan' => now()->toDateString(),
            'status_servis'     => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('customer.servis.index')
            ->with('success', 'Pengajuan servis berhasil dikirim.');
    }
}
