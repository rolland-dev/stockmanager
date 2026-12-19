<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = [
        'parent_id',
        'nom',
        'code',
        'description',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    /**
     * Catégorie parente.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Categorie::class,
            'parent_id'
        );
    }

    /**
     * Sous-catégories.
     */
    public function enfants(): HasMany
    {
        return $this->hasMany(
            Categorie::class,
            'parent_id'
        );
    }
}
