
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('valeurs_champs_personnalises', function (Blueprint $table) {
            $table->id();

            $table->foreignId('champ_personnalise_id')
                ->constrained('champs_personnalises')
                ->restrictOnDelete();

            // Type de l'entité concernée : produit, fournisseur, site, etc.
            $table->string('type_entite', 50);

            // Identifiant de l'entité concernée
            $table->unsignedBigInteger('entite_id');

            // Valeur enregistrée
            $table->text('valeur')->nullable();

            $table->timestamps();

            // Un seul enregistrement par champ et par entité
            $table->unique(
                ['champ_personnalise_id', 'type_entite', 'entite_id'],
                'valeurs_champs_entite_unique'
            );

            $table->index(
                ['type_entite', 'entite_id'],
                'valeurs_entite_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valeurs_champs_personnalises');
    }
};
