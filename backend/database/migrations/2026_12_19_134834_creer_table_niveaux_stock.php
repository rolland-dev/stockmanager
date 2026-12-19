
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niveaux_stock', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('depot_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Quantité physique actuellement présente
            $table->decimal('quantite_stock', 15, 4)->default(0);

            // Quantité réservée pour les commandes
            $table->decimal('quantite_reservee', 15, 4)->default(0);

            // Seuil de déclenchement d'une alerte
            $table->decimal('seuil_alerte', 15, 4)->default(0);

            // Stock minimum souhaité
            $table->decimal('stock_minimum', 15, 4)->default(0);

            // Stock maximum souhaité (facultatif)
            $table->decimal('stock_maximum', 15, 4)->nullable();

            $table->timestamps();

            // Un seul niveau de stock par produit et par dépôt
            $table->unique(
                ['produit_id', 'depot_id'],
                'niveaux_stock_produit_depot_unique'
            );

            $table->index('depot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveaux_stock');
    }
};
