<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParametreConsommationStock extends Model
{
    protected $table = 'parametres_consommation_stock';
    
    protected $fillable = [
        'produit_id',
        'depot_id',
        'mode_calcul',
        'periode_analyse_jours',
        'consommation_journaliere_calculee',
        'consommation_journaliere_manuelle',
        'delai_livraison_jours',
        'delai_securite_jours',
        'stock_securite',
        'date_derniere_analyse',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'periode_analyse_jours' => 'integer',
            'consommation_journaliere_calculee' => 'decimal:4',
            'consommation_journaliere_manuelle' => 'decimal:4',
            'delai_livraison_jours' => 'integer',
            'delai_securite_jours' => 'integer',
            'stock_securite' => 'decimal:4',
            'date_derniere_analyse' => 'datetime',
            'actif' => 'boolean',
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
     * Dépôt concerné.
     */
    public function depot(): BelongsTo
    {
        return $this->belongsTo(Depot::class);
    }
}
