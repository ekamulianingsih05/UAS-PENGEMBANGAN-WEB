<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DyesthaItem extends Model
{
    protected $table = 'dyestha_items';
    protected $fillable = ['judul', 'keterangan'];
}