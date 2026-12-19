<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParametreProduitSite extends Model
{
    protected $table = 'parametres_produits_sites';
    
    protected $fillable = [
        'produit_id',
        'site_id',
        'prix_vente',
        'prix_vente_minimum',
        'reference_locale',
        'actif',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'prix_vente' => 'decimal:4',
            'prix_vente_minimum' => 'decimal:4',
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
     * Site concerné.
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
