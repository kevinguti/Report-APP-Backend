<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SigRegistro extends Model
{
    protected $table = 'sig_records';

    protected $fillable = [
        'place',
        'description',
        'images',
        'date',
    ];

    protected $casts = [
        'images' => 'array',
        'date' => 'datetime',
    ];
}
