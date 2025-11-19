<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMobil;
use App\Models\Mobil;

class StokMobilController extends Controller
{
    public function index(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $stokmobils = StokMobil::with('mobil')->get();
        return view('stokmobil.index', compact('stokmobils'));
    }

    public function create(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $mobils = Mobil::all();
        return view('stokmobil.create', compact('mobils'));
    }

    public function store(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal' => 'required|date',
            'stok' => 'required|integer|min:0',
        ]);

        // Cek apakah sudah ada stok untuk mobil dan tanggal ini
        $existingStok = StokMobil::where('mobil_id', $request->mobil_id)
            ->where('tanggal', $request->tanggal)
            ->first();
            
        if ($existingStok) {
            return back()->with('error', 'Stok untuk mobil dan tanggal ini sudah ada!');
        }

        StokMobil::create($request->all());

        return redirect('/stokmobils')->with('success', 'Stok mobil berhasil ditambahkan!');
    }

    public function edit(Request $request, StokMobil $stokMobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $mobils = Mobil::all();
        return view('stok_mobil.edit', compact('stokMobil', 'mobils'));
    }

    public function update(Request $request, StokMobil $stokMobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal' => 'required|date',
            'stok' => 'required|integer|min:0',
        ]);

        // Cek apakah sudah ada stok untuk mobil dan tanggal ini (selain yang sedang diupdate)
        $existingStok = StokMobil::where('mobil_id', $request->mobil_id)
            ->where('tanggal', $request->tanggal)
            ->where('id', '!=', $stokMobil->id)
            ->first();
            
        if ($existingStok) {
            return back()->with('error', 'Stok untuk mobil dan tanggal ini sudah ada!');
        }

        $stokMobil->update($request->all());

        return redirect('/stokmobils')->with('success', 'Stok mobil berhasil diupdate!');
    }

    public function destroy(Request $request, StokMobil $stokMobil)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $stokMobil->delete();
        return redirect('/stokmobils')->with('success', 'Stok mobil berhasil dihapus!');
    }
}