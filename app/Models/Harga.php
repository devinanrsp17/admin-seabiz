<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Harga extends Model
{
    protected $table = 'hargas';

    protected $fillable = [
        'komoditas',
        'harga',
        'status',
    ];
}

