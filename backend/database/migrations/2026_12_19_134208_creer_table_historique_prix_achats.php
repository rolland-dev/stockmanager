
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_prix_achats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_fournisseur_id')
                ->constrained('produits_fournisseurs')
                ->restrictOnDelete();

            // Ancien prix d'achat
            $table->decimal('prix_achat', 15, 4);

            // Date à laquelle ce prix a été constaté
            $table->date('date_prix');

            // Date de fin d'application du prix (NULL = prix toujours applicable)
            $table->date('date_fin')->nullable();

            // Origine du prix : manuel, commande, facture, import
            $table->string('origine', 30)->default('manuel');

            $table->text('observations')->nullable();

            $table->timestamps();

            $table->index(['produit_fournisseur_id', 'date_prix']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_prix_achats');
    }
};
