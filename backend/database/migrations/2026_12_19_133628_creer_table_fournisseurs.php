<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->restrictOnDelete();

            $table->string('code', 100)->unique();
            $table->string('raison_sociale', 191);
            $table->string('nom_commercial', 191)->nullable();

            $table->string('adresse', 191)->nullable();
            $table->string('complement_adresse', 191)->nullable();
            $table->string('code_postal', 20)->nullable();
            $table->string('ville', 100)->nullable();
            $table->string('pays', 100)->nullable();

            $table->string('telephone', 30)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('site_web', 191)->nullable();

            $table->string('numero_fiscal', 100)->nullable();

            $table->text('observations')->nullable();

            $table->boolean('actif')->default(true);

            $table->timestamps();

            $table->index('site_id');
            $table->index('raison_sociale');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};