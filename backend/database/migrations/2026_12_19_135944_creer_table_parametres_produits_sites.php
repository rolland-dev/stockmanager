
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_produits_sites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->foreignId('site_id')
                ->constrained('sites')
                ->restrictOnDelete();

            // Prix de vente propre à ce site
            // NULL = utilisation du prix général du produit
            $table->decimal('prix_vente', 15, 4)->nullable();

            // Prix minimum autorisé sur ce site
            $table->decimal('prix_vente_minimum', 15, 4)->nullable();

            // Référence locale facultative
            $table->string('reference_locale', 100)->nullable();

            // Permet de désactiver le produit uniquement sur ce site
            $table->boolean('actif')->default(true);

            $table->text('observations')->nullable();

            $table->timestamps();

            // Un seul paramétrage par produit et par site
            $table->unique(
                ['produit_id', 'site_id'],
                'param_produit_site_unique'
            );

            $table->index('site_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_produits_sites');
    }
};
