<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchs extends Model
{
    protected $fillable = [
    "nama_produk",
    "harga",
    "gambar_produk"
    ];
}
