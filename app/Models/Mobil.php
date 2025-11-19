<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mobil',
        'tipe_mobil',
        'harga_per_hari',
    ];

    // Relasi ke StokMobil
    public function stokMobils()
    {
        return $this->hasMany(StokMobil::class, 'mobil_id');
    }

    // Relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'mobil_id');
    }
}