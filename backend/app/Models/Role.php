<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'description',
        'systeme',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'systeme' => 'boolean',
            'actif' => 'boolean',
        ];
    }

    /**
     * Permissions associées à ce rôle.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'permission_role',
            'role_id',
            'permission_id'
        )->withTimestamps();
    }

    /**
     * Utilisateurs auxquels ce rôle est attribué.
     */
    public function utilisateurs(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'utilisateur_role',
            'role_id',
            'user_id'
        )
        ->withPivot('site_id')
        ->withTimestamps();
    }
}