<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DyesthaItem extends Model
{
    use HasFactory;

    protected $table = 'dyestha_items';
    protected $fillable = ['judul', 'keterangan'];
}