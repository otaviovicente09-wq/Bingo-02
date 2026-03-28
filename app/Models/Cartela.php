<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cartela extends Model
{
    protected $fillable = [
        'codigo_venda',
        'numeros',
        'vendida',
        'hash',
        'numeros',
        'valor',
        ];

    protected $casts = [
        'numeros' => 'array',
    ];
}
