<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $mobils = Mobil::all();
        return view('mobil.index', compact('mobils'));
    }

    public function create(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'tipe_mobil' => 'required|in:Reguler,Premium',
            'harga_per_hari' => 'required|numeric|min:0',
        ]);

        Mobil::create($request->all());

        return redirect('/mobils')->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function edit(Request $request, Mobil $mobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'tipe_mobil' => 'required|in:Reguler,Premium',
            'harga_per_hari' => 'required|numeric|min:0',
        ]);

        $mobil->update($request->all());

        return redirect('/mobils')->with('success', 'Mobil berhasil diupdate!');
    }

    public function destroy(Request $request, Mobil $mobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $mobil->delete();
        return redirect('/mobils')->with('success', 'Mobil berhasil dihapus!');
    }
}