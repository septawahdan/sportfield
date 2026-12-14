<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportField extends Model
{
    protected $fillable = [
        'gambar',
        'nama_lapangan',
        'jenis',
        'lokasi',
        'kondisi',
    ];
}
