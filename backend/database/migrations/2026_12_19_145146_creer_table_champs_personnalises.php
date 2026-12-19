
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('champs_personnalises', function (Blueprint $table) {
            $table->id();

            // Nom technique du champ
            $table->string('code', 100)->unique();

            // Libellé affiché à l'utilisateur
            $table->string('nom', 150);

            // Entité concernée : produit, fournisseur, site, etc.
            $table->string('type_entite', 50);

            // Type de donnée : texte, nombre, date, liste, booleen
            $table->string('type_donnee', 30);

            // Indique si le champ est obligatoire
            $table->boolean('obligatoire')->default(false);

            // Valeur par défaut éventuelle
            $table->text('valeur_defaut')->nullable();

            // Options possibles pour un champ de type liste
            $table->json('options')->nullable();

            // Ordre d'affichage
            $table->unsignedSmallInteger('ordre')->default(0);

            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->index('type_entite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('champs_personnalises');
    }
};
