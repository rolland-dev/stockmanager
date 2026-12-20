<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $fillable = [
        'site_id',
        'code',
        'raison_sociale',
        'nom_commercial',
        'adresse',
        'complement_adresse',
        'code_postal',
        'ville',
        'pays',
        'telephone',
        'email',
        'site_web',
        'numero_fiscal',
        'observations',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    /**
     * Site auquel appartient le fournisseur.
     * NULL signifie que le fournisseur est commun à tous les sites.
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Contacts du fournisseur.
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(ContactFournisseur::class);
    }

    /**
     * Produits associés à ce fournisseur.
     */
    public function produits(): HasMany
    {
        return $this->hasMany(ProduitFournisseur::class);
    }
}
