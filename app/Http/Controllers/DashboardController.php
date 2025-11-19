<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Mobil;
use App\Models\Admin;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        // Ambil data untuk dashboard
        $totalTransaksi = Transaksi::count();
        $totalMobil = Mobil::count();
        $totalAdmin = Admin::count();
        
        // Hitung jumlah transaksi dengan status pending
        $transaksistatus = Transaksi::where('status_pembayaran', 'pending')->count();
        
        // Ambil transaksi terbaru
        $transaksiTerbaru = Transaksi::with(['admin', 'mobil'])->latest()->take(5)->get();
        
        return view('dashboard', compact('totalTransaksi', 'totalMobil', 'totalAdmin', 'transaksistatus', 'transaksiTerbaru'));
    }
}