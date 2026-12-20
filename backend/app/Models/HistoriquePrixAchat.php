<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriquePrixAchat extends Model
{
    
    protected $fillable = [
        'produit_fournisseur_id',
        'prix_achat',
        'date_prix',
        'date_fin',
        'origine',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'prix_achat' => 'decimal:4',
            'date_prix' => 'date',
            'date_fin' => 'date',
        ];
    }

    /**
     * Association entre le produit et le fournisseur concerné.
     */
    public function produitFournisseur(): BelongsTo
    {
        return $this->belongsTo(ProduitFournisseur::class);
    }
}
