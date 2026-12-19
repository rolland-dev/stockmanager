<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NiveauStock extends Model
{
    protected $table = 'niveaux_stock';
    
    protected $fillable = [
        'produit_id',
        'depot_id',
        'quantite_stock',
        'quantite_reservee',
        'seuil_alerte',
        'stock_minimum',
        'stock_maximum',
    ];

    protected function casts(): array
    {
        return [
            'quantite_stock' => 'decimal:4',
            'quantite_reservee' => 'decimal:4',
            'seuil_alerte' => 'decimal:4',
            'stock_minimum' => 'decimal:4',
            'stock_maximum' => 'decimal:4',
        ];
    }

    /**
     * Produit concerné.
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Dépôt dans lequel se trouve le stock.
     */
    public function depot(): BelongsTo
    {
        return $this->belongsTo(Depot::class);
    }

    /**
     * Quantité réellement disponible.
     */
    public function getQuantiteDisponibleAttribute(): float
    {
        return (float) $this->quantite_stock
            - (float) $this->quantite_reservee;
    }
}
