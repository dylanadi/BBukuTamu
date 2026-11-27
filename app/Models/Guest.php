<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $table = 'guests';

    // Kolom yang boleh diisi langsung melalui Guest::create(...)
    protected $fillable = [
        'nama',
        'telp',
        'alamat',
    ];
}
