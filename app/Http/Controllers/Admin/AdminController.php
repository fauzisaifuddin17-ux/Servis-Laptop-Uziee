<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $admins = User::where('role', 'admin')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.kelola-admin.index', compact('admins', 'search'));
    }

    public function create()
    {
        return view('admin.kelola-admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'admin',
        ]);

        return redirect()->route('admin.kelola-admin.index')
            ->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function destroy(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(404);
        }

        if ($admin->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai login.');
        }

        $admin->delete();

        return redirect()->route('admin.kelola-admin.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
