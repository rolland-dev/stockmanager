
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversions_unites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            // Unité utilisée pour la saisie
            $table->foreignId('unite_source_id')
                ->constrained('unites')
                ->restrictOnDelete();

            // Unité de référence du stock
            $table->foreignId('unite_cible_id')
                ->constrained('unites')
                ->restrictOnDelete();

            // Quantité obtenue dans l'unité cible
            $table->decimal('coefficient', 15, 6);

            $table->boolean('actif')->default(true);

            $table->timestamps();

            // Une seule conversion par produit et paire d'unités
            $table->unique(
                ['produit_id', 'unite_source_id', 'unite_cible_id'],
                'conv_unites_produit_source_cible_unique'
            );

            $table->index('unite_source_id');
            $table->index('unite_cible_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversions_unites');
    }
};
