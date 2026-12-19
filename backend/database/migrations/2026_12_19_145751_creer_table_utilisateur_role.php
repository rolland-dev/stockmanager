<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur_role', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            // NULL = rôle global, sinon rôle limité à un site
            $table->foreignId('site_id')
                ->nullable()
                ->constrained('sites')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['user_id', 'role_id', 'site_id'],
                'utilisateur_role_unique'
            );

            $table->index('site_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateur_role');
    }
};