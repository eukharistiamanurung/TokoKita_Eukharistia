<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Nama Tabel
    |--------------------------------------------------------------------------
    */

    protected $table = 'produk';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'nama_produk',
        'harga',
        'deskripsi',
        'stok',
        'gambar',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessor URL Gambar
    |--------------------------------------------------------------------------
    */

    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }

        return asset('images/no-image.png');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Pesanan
    |--------------------------------------------------------------------------
    | Satu produk dapat dipesan berkali-kali
    */

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}