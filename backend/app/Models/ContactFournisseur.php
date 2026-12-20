<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactFournisseur extends Model
{
    protected $table = 'contacts_fournisseurs';
    
    protected $fillable = [
        'fournisseur_id',
        'nom',
        'prenom',
        'fonction',
        'telephone',
        'telephone_mobile',
        'email',
        'principal',
        'actif',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'principal' => 'boolean',
            'actif' => 'boolean',
        ];
    }

    /**
     * Fournisseur auquel appartient ce contact.
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }
}
