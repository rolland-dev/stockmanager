<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversionUnite extends Model
{
    protected $table = 'conversions_unites';
    
    protected $fillable = [
        'produit_id',
        'unite_source_id',
        'unite_cible_id',
        'coefficient',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'coefficient' => 'decimal:6',
            'actif' => 'boolean',
        ];
    }

    /**
     * Produit concerné par la conversion.
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Unité de départ.
     */
    public function uniteSource(): BelongsTo
    {
        return $this->belongsTo(
            Unite::class,
            'unite_source_id'
        );
    }

    /**
     * Unité d'arrivée.
     */
    public function uniteCible(): BelongsTo
    {
        return $this->belongsTo(
            Unite::class,
            'unite_cible_id'
        );
    }
}
