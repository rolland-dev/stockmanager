<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
    public function utilisateurs(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'utilisateur_site',
            'site_id',
            'user_id'
        )->withTimestamps();
    }

    /**
     * Rôles attribués aux utilisateurs de ce site.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'utilisateur_role',
            'site_id',
            'role_id'
        )
        ->withPivot('user_id')
        ->withTimestamps();
    }
}