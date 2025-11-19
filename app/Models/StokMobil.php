<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobil_id',
        'tanggal',
        'stok',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke Mobil
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }
    
    // Relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'mobil_id');
    }
}