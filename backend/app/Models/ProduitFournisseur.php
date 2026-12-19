<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProduitFournisseur extends Model
{
    protected $table = "produits_fournisseurs";

    protected $fillable = [
        'produit_id',
        'fournisseur_id',
        'reference_fournisseur',
        'prix_achat',
        'delai_livraison_jours',
        'quantite_minimale',
        'quantite_conditionnement',
        'principal',
        'actif',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'prix_achat' => 'decimal:4',
            'delai_livraison_jours' => 'integer',
            'quantite_minimale' => 'decimal:4',
            'quantite_conditionnement' => 'decimal:4',
            'principal' => 'boolean',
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
     * Fournisseur concerné.
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Historique des prix d'achat.
     */
    public function historiquePrix(): HasMany
    {
        return $this->hasMany(HistoriquePrixAchat::class);
    }
}
