<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    
    protected $fillable = [
        'produit_id',
        'depot_id',
        'type_mouvement',
        'quantite',
        'quantite_avant',
        'quantite_apres',
        'cout_unitaire',
        'type_document',
        'document_id',
        'user_id',
        'date_mouvement',
        'motif',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'decimal:4',
            'quantite_avant' => 'decimal:4',
            'quantite_apres' => 'decimal:4',
            'cout_unitaire' => 'decimal:4',
            'date_mouvement' => 'datetime',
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

    /**
     * Utilisateur à l'origine du mouvement.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
