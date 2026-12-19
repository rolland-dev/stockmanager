<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChampPersonnalise extends Model
{
    protected $table = 'champs_personnalises';

    protected $fillable = [
        'code',
        'nom',
        'type_entite',
        'type_donnee',
        'obligatoire',
        'valeur_defaut',
        'options',
        'ordre',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'obligatoire' => 'boolean',
            'options' => 'array',
            'ordre' => 'integer',
            'actif' => 'boolean',
        ];
    }

    /**
     * Valeurs enregistrées pour ce champ personnalisé.
     */
    public function valeurs(): HasMany
    {
        return $this->hasMany(
            ValeurChampPersonnalise::class,
            'champ_personnalise_id'
        );
    }
}
