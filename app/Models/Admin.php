<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isKasir()
    {
        return $this->role === 'kasir';
    }

    public function isPelanggan()
    {
        return $this->role === 'pelanggan';
    }

    // relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'admin_id');
    }
}