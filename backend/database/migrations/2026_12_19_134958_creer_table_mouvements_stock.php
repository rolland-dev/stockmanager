
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('depot_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Type : entree, sortie, transfert_entrant, transfert_sortant,
            // retour_client, retour_fournisseur, perte, casse, ajustement
            $table->string('type_mouvement', 40);

            // Quantité exprimée dans l'unité de référence du produit
            $table->decimal('quantite', 15, 4);

            // Stock avant et après le mouvement
            $table->decimal('quantite_avant', 15, 4);
            $table->decimal('quantite_apres', 15, 4);

            // Coût unitaire au moment du mouvement (facultatif)
            $table->decimal('cout_unitaire', 15, 4)->nullable();

            // Document ou opération à l'origine du mouvement
            $table->string('type_document', 50)->nullable();
            $table->unsignedBigInteger('document_id')->nullable();

            // Utilisateur ayant effectué le mouvement
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('date_mouvement');

            $table->text('motif')->nullable();

            $table->timestamps();

            $table->index(
                ['produit_id', 'depot_id', 'date_mouvement'],
                'mouvements_stock_produit_depot_date_idx'
            );

            $table->index('type_mouvement');
            $table->index(['type_document', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
