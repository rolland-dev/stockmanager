
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            // Nom technique du rôle
            $table->string('code', 100)->unique();

            // Nom affiché à l'utilisateur
            $table->string('nom', 150);

            $table->text('description')->nullable();

            // Rôle système ou créé par l'administrateur
            $table->boolean('systeme')->default(false);

            $table->boolean('actif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
