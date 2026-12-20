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

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function marque(): BelongsTo
    {
        return $this->belongsTo(Marque::class);
    }

    public function unite(): BelongsTo
    {
        return $this->belongsTo(Unite::class);
    }

    public function fournisseurs(): HasMany
    {
        return $this->hasMany(ProduitFournisseur::class);
    }

    public function parametresSites(): HasMany
    {
        return $this->hasMany(ParametreProduitSite::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function lignesTransferts(): HasMany
    {
        return $this->hasMany(LigneTransfertStock::class);
    }

    public function niveauxStock(): HasMany
    {
        return $this->hasMany(NiveauStock::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(ReservationStock::class);
    }

    public function parametresConsommation(): HasMany
    {
        return $this->hasMany(ParametreConsommationStock::class);
    }

   
}
