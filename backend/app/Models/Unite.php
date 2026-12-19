<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    protected $fillable = [
        'nom',
        'symbole',
        'precision',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'precision' => 'integer',
            'actif' => 'boolean',
        ];
    }
}
