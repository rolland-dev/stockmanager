<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationStock extends Model
{
    protected $table = 'reservations_stock';

    protected $fillable = [
        'produit_id',
        'depot_id',
        'quantite',
        'type_document',
        'document_id',
        'user_id',
        'statut',
        'date_reservation',
        'date_expiration',
        'motif',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'decimal:4',
            'date_reservation' => 'datetime',
            'date_expiration' => 'datetime',
        ];
    }

    /**
     * Produit réservé.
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
     * Utilisateur à l'origine de la réservation.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
