<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneTransfertStock extends Model
{
    protected $table = 'lignes_transferts_stock';
    
    protected $fillable = [
        'transfert_id',
        'produit_id',
        'quantite_prevue',
        'quantite_recue',
        'cout_unitaire',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'quantite_prevue' => 'decimal:4',
            'quantite_recue' => 'decimal:4',
            'cout_unitaire' => 'decimal:4',
        ];
    }

    /**
     * Transfert auquel appartient cette ligne.
     */
    public function transfert(): BelongsTo
    {
        return $this->belongsTo(TransfertStock::class);
    }

    /**
     * Produit transféré.
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
}
