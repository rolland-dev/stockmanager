<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();

            // Site propriétaire : NULL = produit commun
            $table->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->restrictOnDelete();

            // Classification
            $table->foreignId('categorie_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('marque_id')
                ->nullable()
                ->constrained('marques')
                ->restrictOnDelete();

            // Identification
            $table->string('reference', 100)->unique();
            $table->string('code_barres', 100)->nullable()->unique();
            $table->string('designation', 191);
            $table->text('description')->nullable();

            // Unité de gestion du stock
            $table->foreignId('unite_id')
                ->constrained('unites')
                ->restrictOnDelete();

            // Prix indicatifs
            $table->decimal('prix_achat', 15, 4)->default(0);
            $table->decimal('prix_vente', 15, 4)->default(0);

            // Gestion
            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->index('site_id');
            $table->index('categorie_id');
            $table->index('marque_id');
            $table->index('designation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};