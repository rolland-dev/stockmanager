<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts_fournisseurs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fournisseur_id')
                ->constrained('fournisseurs')
                ->restrictOnDelete();

            $table->string('nom', 100);
            $table->string('prenom', 100)->nullable();
            $table->string('fonction', 100)->nullable();

            $table->string('telephone', 30)->nullable();
            $table->string('telephone_mobile', 30)->nullable();
            $table->string('email', 191)->nullable();

            $table->boolean('principal')->default(false);
            $table->boolean('actif')->default(true);

            $table->text('observations')->nullable();

            $table->timestamps();

            $table->index('fournisseur_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts_fournisseurs');
    }
};