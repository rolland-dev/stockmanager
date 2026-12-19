<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransfertStock extends Model
{
    protected $table = 'transferts_stock';
    
    protected $fillable = [
        'depot_source_id',
        'depot_destination_id',
        'statut',
        'user_id',
        'date_transfert',
        'date_reception',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'date_transfert' => 'datetime',
            'date_reception' => 'datetime',
        ];
    }

    /**
     * Dépôt depuis lequel les produits sont transférés.
     */
    public function depotSource(): BelongsTo
    {
        return $this->belongsTo(
            Depot::class,
            'depot_source_id'
        );
    }

    /**
     * Dépôt qui reçoit les produits.
     */
    public function depotDestination(): BelongsTo
    {
        return $this->belongsTo(
            Depot::class,
            'depot_destination_id'
        );
    }

    /**
     * Utilisateur responsable du transfert.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Lignes du transfert.
     */
    public function lignes(): HasMany
    {
        return $this->hasMany(LigneTransfertStock::class);
    }
}
