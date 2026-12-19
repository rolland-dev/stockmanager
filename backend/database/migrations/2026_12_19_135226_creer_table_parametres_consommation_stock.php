
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_consommation_stock', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('depot_id')
                ->constrained('depots')
                ->restrictOnDelete();

            // Mode de calcul : automatique, manuel ou mixte
            $table->string('mode_calcul', 20)->default('mixte');

            // Période utilisée pour analyser la consommation
            $table->unsignedSmallInteger('periode_analyse_jours')->default(90);

            // Consommation moyenne calculée automatiquement par jour
            $table->decimal('consommation_journaliere_calculee', 15, 4)
                ->default(0);

            // Consommation journalière corrigée manuellement
            $table->decimal('consommation_journaliere_manuelle', 15, 4)
                ->nullable();

            // Délai habituel de livraison, en jours
            $table->unsignedSmallInteger('delai_livraison_jours')->default(0);

            // Marge supplémentaire de sécurité, en jours
            $table->unsignedSmallInteger('delai_securite_jours')->default(0);

            // Stock de sécurité calculé ou ajusté
            $table->decimal('stock_securite', 15, 4)->default(0);

            // Date de la dernière analyse automatique
            $table->dateTime('date_derniere_analyse')->nullable();

            $table->boolean('actif')->default(true);

            $table->timestamps();

            // Un seul paramétrage par produit et par dépôt
            $table->unique(
                ['produit_id', 'depot_id'],
                'param_conso_produit_depot_unique'
            );

            $table->index('depot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_consommation_stock');
    }
};
