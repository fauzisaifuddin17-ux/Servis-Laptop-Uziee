<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $servis = Servis::with('user')
            ->when($search, function ($query, $search) {
                $query->where('merk_laptop', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->when($status, function ($query, $status) {
                $query->where('status_servis', $status);
            })
            ->latest()
            ->get();

        return view('admin.servis.index', compact('servis', 'search', 'status'));
    }

    public function edit(Servis $servis)
    {
        $servis->load('user');
        return view('admin.servis.edit', compact('servis'));
    }

    public function update(Request $request, Servis $servis)
    {
        $data = $request->validate([
            'status_servis' => 'required|in:Menunggu Konfirmasi,Diperiksa,Sedang Dikerjakan,Selesai,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $servis->update($data);

        return redirect()->route('admin.servis.index')->with('success', 'Status servis berhasil diperbarui.');
    }

    public function destroy(Servis $servis)
    {
        $servis->delete();

        return redirect()->route('admin.servis.index')->with('success', 'Data servis berhasil dihapus.');
    }
}
