<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'nama',
        'no_telepon',
        'email',
        'alamat'
    ];

    // relasi ke kendaraan (satu pelanggan memiliki banyak kendaraan)
    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class, 'id_pelanggan', 'id_pelanggan');
    }

    // relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

    // Accessor untuk nama lengkap
    public function getNamaLengkapAttribute()
    {
        return ucwords(strtolower($this->nama));
    }

    // scope pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}")
            ->orWhere('no_telepon', 'like', "%{$keyword}")
            ->orWhere('email', 'like', "%{$keyword}");
    }
}
