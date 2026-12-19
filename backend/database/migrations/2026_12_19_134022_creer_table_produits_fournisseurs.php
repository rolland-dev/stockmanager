
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits_fournisseurs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('fournisseur_id')
                ->constrained('fournisseurs')
                ->restrictOnDelete();

            // Référence du produit chez ce fournisseur
            $table->string('reference_fournisseur', 100)->nullable();

            // Prix d'achat actuel proposé par ce fournisseur
            $table->decimal('prix_achat', 15, 4)->default(0);

            // Délai habituel de livraison, en jours
            $table->unsignedSmallInteger('delai_livraison_jours')->nullable();

            // Quantité minimale de commande
            $table->decimal('quantite_minimale', 15, 4)->default(1);

            // Quantité correspondant à un conditionnement d'achat
            $table->decimal('quantite_conditionnement', 15, 4)->default(1);

            // Fournisseur principal pour ce produit
            $table->boolean('principal')->default(false);

            $table->boolean('actif')->default(true);

            $table->text('observations')->nullable();

            $table->timestamps();

            // Un seul enregistrement par couple produit / fournisseur
            $table->unique(['produit_id', 'fournisseur_id']);

            $table->index('fournisseur_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_fournisseurs');
    }
};
