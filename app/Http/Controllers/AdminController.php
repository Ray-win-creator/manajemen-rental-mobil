<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        $admins = Admin::all();
        return view('admin.index', compact('admins'));
    }

    public function create(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        return view('admin.create');
    }

    public function store(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,kasir,pelanggan'
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect('/admins')->with('success', 'Admin berhasil ditambahkan!');
    }

    public function edit(Request $request, Admin $admin)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,'.$admin->id,
            'role' => 'required|in:admin,kasir,pelanggan'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role
        ];

        // Jika password diisi, update password
        if ($request->password) {
            $request->validate([
                'password' => 'min:6'
            ]);
            $updateData['password'] = Hash::make($request->password);
        }

        $admin->update($updateData);

        return redirect('/admins')->with('success', 'Admin berhasil diupdate!');
    }

    public function destroy(Request $request, Admin $admin)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Hanya admin yang bisa mengakses
        $userRole = session('user_role');
        if ($userRole !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        
        // Jangan biarkan menghapus diri sendiri
        $userId = session('user_id');
        if ($admin->id == $userId) {
            return redirect('/admins')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        
        $admin->delete();
        return redirect('/admins')->with('success', 'Admin berhasil dihapus!');
    }
}