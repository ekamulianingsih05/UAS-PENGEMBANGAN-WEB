<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeuanganGede extends Model
{
    use HasFactory;

    protected $table = 'keuangan_gede';

    protected $fillable = [
        'tanggal',
        'keterangan',
        'jenis',
        'kategori',
        'nominal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'integer',
    ];
}