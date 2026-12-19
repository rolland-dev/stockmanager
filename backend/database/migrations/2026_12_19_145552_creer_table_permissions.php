<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();

            // Identifiant technique unique de la permission
            $table->string('code', 100)->unique();

            // Nom affiché à l'utilisateur
            $table->string('nom', 150);

            // Description de la permission
            $table->text('description')->nullable();

            // Module concerné : produits, stocks, fournisseurs, etc.
            $table->string('module', 100);

            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->index('module');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};