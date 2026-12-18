<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $fillable = [
        'nom',
        'code',
        'adresse',
        'telephone',
        'email',
        'actif',
    ];

    public function depots(): HasMany
    {
        return $this->hasMany(Depot::class);
    }
}