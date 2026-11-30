<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkincareEka extends Model
{
    use HasFactory;

    protected $table = 'eka_skincares';

    protected $fillable = [
        'nama_produk',
        'merek',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
    ];
}