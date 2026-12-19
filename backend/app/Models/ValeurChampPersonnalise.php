<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ValeurChampPersonnalise extends Model
{
    protected $table = 'valeurs_champs_personnalises';
    
    protected $fillable = [
        'champ_personnalise_id',
        'type_entite',
        'entite_id',
        'valeur',
    ];

    /**
     * Champ personnalisé auquel appartient cette valeur.
     */
    public function champPersonnalise(): BelongsTo
    {
        return $this->belongsTo(
            ChampPersonnalise::class,
            'champ_personnalise_id'
        );
    }
}
