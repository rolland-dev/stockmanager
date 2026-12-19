<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = [
        'site_id',
        'categorie_id',
        'marque_id',
        'reference',
        'code_barres',
        'designation',
        'description',
        'unite_id',
        'prix_achat',
        'prix_vente',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'prix_achat' => 'decimal:4',
            'prix_vente' => 'decimal:4',
            'actif' => 'boolean',
        ];
    }

    /**
     * Site propriétaire du produit.
     * NULL signifie que le produit est commun à tous les sites.
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Catégorie du produit.
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Marque du produit.
     */
    public function marque(): BelongsTo
    {
        return $this->belongsTo(Marque::class);
    }

    /**
     * Unité de stockage du produit.
     */
    public function unite(): BelongsTo
    {
        return $this->belongsTo(Unite::class);
    }

    /**
     * Fournisseurs associés au produit.
     */
    public function fournisseurs(): HasMany
    {
        return $this->hasMany(ProduitFournisseur::class);
    }

    /**
     * Paramètres spécifiques du produit par site.
     */
    public function parametresSites(): HasMany
    {
        return $this->hasMany(ParametreProduitSite::class);
    }
}
