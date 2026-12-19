
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_transferts_stock', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transfert_id')
                ->constrained('transferts_stock')
                ->restrictOnDelete();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            // Quantité prévue au départ
            $table->decimal('quantite_prevue', 15, 4);

            // Quantité réellement réceptionnée
            $table->decimal('quantite_recue', 15, 4)->nullable();

            // Coût unitaire indicatif au moment du transfert
            $table->decimal('cout_unitaire', 15, 4)->nullable();

            $table->text('observations')->nullable();

            $table->timestamps();

            // Un produit ne peut apparaître qu'une fois par transfert
            $table->unique(
                ['transfert_id', 'produit_id'],
                'lignes_transfert_produit_unique'
            );

            $table->index('produit_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_transferts_stock');
    }
};
