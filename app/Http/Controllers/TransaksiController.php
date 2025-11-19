<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Mobil;
use App\Models\StokMobil;
use App\Models\Admin;

class TransaksiController extends Controller
{
    // Tampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with('mobil')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    // Tampilkan form create transaksi
    public function create(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $mobils = Mobil::all();
        return view('transaksi.create', compact('mobils'));
    }

    // Simpan transaksi baru
    public function store(Request $request)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_mobil' => 'required|integer|min:1',
            'tipe_pembayaran' => 'required|in:cash,transfer',
        ]);

        // Get the logged in user ID from session
        $userId = session('user_id');
        
        // Periksa apakah admin dengan ID ini ada
        $admin = Admin::find($userId);
        if (!$admin) {
            return back()->with('error', 'User tidak ditemukan. Silakan login kembali.');
        }
        
        // Get mobil info
        $mobil = Mobil::findOrFail($request->mobil_id);
        
        // Hitung jumlah hari (lebih fleksibel)
        $tanggalSewa = new \DateTime($request->tanggal_sewa);
        $tanggalKembali = new \DateTime($request->tanggal_kembali);
        // Hitung selisih hari tanpa memperdulikan urutan tanggal
        $interval = $tanggalSewa->diff($tanggalKembali);
        $selisihHari = $interval->days + 1; // +1 karena termasuk hari sewa
        
        // Hitung total biaya: jumlah mobil * harga per hari * jumlah hari
        $totalBiaya = $request->jumlah_mobil * $mobil->harga_per_hari * $selisihHari;

        // Kurangi stok mobil secara keseluruhan (bukan per hari)
        // Cari stok mobil yang tersedia
        $stokMobil = StokMobil::where('mobil_id', $request->mobil_id)->first();
        
        if ($stokMobil) {
            // Jika stok ditemukan, kurangi stoknya
            if ($stokMobil->stok >= $request->jumlah_mobil) {
                $stokMobil->stok -= $request->jumlah_mobil;
                $stokMobil->save();
            } else {
                // Jika stok tidak mencukupi
                $pesanError = 'Stok mobil tidak mencukupi! ';
                $pesanError .= 'Stok yang tersedia adalah ' . $stokMobil->stok . ' unit, ';
                $pesanError .= 'sedangkan yang dibutuhkan adalah ' . $request->jumlah_mobil . ' unit.';
                
                return back()->with('error', $pesanError);
            }
        } else {
            // Jika tidak ada stok mobil sama sekali
            $pesanError = 'Tidak ada stok mobil tersedia untuk mobil ini.';
            return back()->with('error', $pesanError);
        }

        // Simpan transaksi
        Transaksi::create([
            'admin_id' => $userId,
            'mobil_id' => $request->mobil_id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_mobil' => $request->jumlah_mobil,
            'total_biaya' => $totalBiaya,
            'status_pembayaran' => 'pending',
            'tipe_pembayaran' => $request->tipe_pembayaran,
        ]);

        return redirect('/transaksis')->with('success', 'Transaksi berhasil dibuat!');
    }

    // Tampilkan form edit transaksi
    public function edit(Request $request, Transaksi $transaksi)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $mobils = Mobil::all();
        return view('transaksi.edit', compact('transaksi', 'mobils'));
    }

    // Update transaksi
    public function update(Request $request, Transaksi $transaksi)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_mobil' => 'required|integer|min:1',
            'total_biaya' => 'required|numeric',
            'tipe_pembayaran' => 'required|in:cash,transfer',
        ]);

        // Get the logged in user ID from session
        $userId = session('user_id');
        
        // Periksa apakah admin dengan ID ini ada
        $admin = Admin::find($userId);
        if (!$admin) {
            return back()->with('error', 'User tidak ditemukan. Silakan login kembali.');
        }
        
        // Get mobil info
        $mobil = Mobil::findOrFail($request->mobil_id);
        
        // Hitung jumlah hari (lebih fleksibel)
        $tanggalSewa = new \DateTime($request->tanggal_sewa);
        $tanggalKembali = new \DateTime($request->tanggal_kembali);
        // Hitung selisih hari tanpa memperdulikan urutan tanggal
        $interval = $tanggalSewa->diff($tanggalKembali);
        $selisihHari = $interval->days + 1; // +1 karena termasuk hari sewa
        
        // Hitung total biaya: jumlah mobil * harga per hari * jumlah hari
        $totalBiaya = $request->jumlah_mobil * $mobil->harga_per_hari * $selisihHari;

        // Update transaksi
        $transaksi->update([
            'admin_id' => $userId,
            'mobil_id' => $request->mobil_id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_mobil' => $request->jumlah_mobil,
            'total_biaya' => $totalBiaya,
            'tipe_pembayaran' => $request->tipe_pembayaran,
        ]);

        return redirect('/transaksis')->with('success', 'Transaksi berhasil diperbarui!');
    }

    // Hapus transaksi
    public function destroy(Request $request, Transaksi $transaksi)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $transaksi->delete();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
    
    // Update status pembayaran transaksi
    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        // Pengecekan autentikasi manual
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }
        
        $request->validate([
            'status_pembayaran' => 'required|in:pending,lunas',
        ]);
        
        // Update status pembayaran
        $transaksi->update([
            'status_pembayaran' => $request->status_pembayaran,
        ]);
        
        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
