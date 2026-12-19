
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferts_stock', function (Blueprint $table) {
            $table->id();

            // Dépôt d'origine
            $table->foreignId('depot_source_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Dépôt de destination
            $table->foreignId('depot_destination_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Statut : brouillon, en_transit, recu, annule
            $table->string('statut', 20)->default('brouillon');

            // Utilisateur ayant créé le transfert
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Dates importantes
            $table->dateTime('date_transfert')->nullable();
            $table->dateTime('date_reception')->nullable();

            $table->text('observations')->nullable();

            $table->timestamps();

            $table->index('depot_source_id');
            $table->index('depot_destination_id');
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts_stock');
    }
};
