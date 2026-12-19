
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations_stock', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('depot_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Quantité réservée dans l'unité de référence du produit
            $table->decimal('quantite', 15, 4);

            // Document à l'origine de la réservation (commande client, etc.)
            $table->string('type_document', 50)->nullable();
            $table->unsignedBigInteger('document_id')->nullable();

            // Utilisateur ayant effectué la réservation
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Statut : active, liberee, consommee, annulee
            $table->string('statut', 20)->default('active');

            $table->dateTime('date_reservation');

            $table->dateTime('date_expiration')->nullable();

            $table->text('motif')->nullable();

            $table->timestamps();

            $table->index(
                ['produit_id', 'depot_id', 'statut'],
                'reservations_stock_produit_depot_statut_idx'
            );

            $table->index(['type_document', 'document_id']);
            $table->index('date_expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations_stock');
    }
};
