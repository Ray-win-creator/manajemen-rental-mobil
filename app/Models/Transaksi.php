<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'mobil_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'jumlah_mobil',
        'total_biaya',
        'status_pembayaran',
        'tipe_pembayaran',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];

    // Relasi ke Admin (penyewa)
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    // Relasi ke Mobil
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }
    
    // Accessor untuk menghitung jumlah hari dengan lebih fleksibel
    public function getJumlahHariAttribute()
    {
        $tanggalSewa = $this->tanggal_sewa;
        $tanggalKembali = $this->tanggal_kembali;
        
        if ($tanggalSewa && $tanggalKembali) {
            $interval = $tanggalSewa->diff($tanggalKembali);
            return $interval->days + 1; // +1 karena termasuk hari sewa
        }
        
        return 0;
    }
}