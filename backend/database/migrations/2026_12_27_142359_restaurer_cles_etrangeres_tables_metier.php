
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sites et dépôts
        Schema::table('depots', function (Blueprint $table) {
            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();
        });

        // Catégories
        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('parent_id')
                ->references('id')->on('categories')
                ->restrictOnDelete();
        });

        // Fournisseurs
        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();
        });

        Schema::table('contacts_fournisseurs', function (Blueprint $table) {
            $table->foreign('fournisseur_id')
                ->references('id')->on('fournisseurs')
                ->restrictOnDelete();
        });

        // Produits
        Schema::table('produits', function (Blueprint $table) {
            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();

            $table->foreign('categorie_id')
                ->references('id')->on('categories')
                ->restrictOnDelete();

            $table->foreign('marque_id')
                ->references('id')->on('marques')
                ->restrictOnDelete();

            $table->foreign('unite_id')
                ->references('id')->on('unites')
                ->restrictOnDelete();
        });

        // Associations produits et fournisseurs
        Schema::table('produits_fournisseurs', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('fournisseur_id')
                ->references('id')->on('fournisseurs')
                ->restrictOnDelete();
        });

        // Historique des prix
        Schema::table('historique_prix_achats', function (Blueprint $table) {
            $table->foreign('produit_fournisseur_id')
                ->references('id')->on('produits_fournisseurs')
                ->restrictOnDelete();
        });

        // Conversions d'unités
        Schema::table('conversions_unites', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('unite_source_id')
                ->references('id')->on('unites')
                ->restrictOnDelete();

            $table->foreign('unite_cible_id')
                ->references('id')->on('unites')
                ->restrictOnDelete();
        });

        // Niveaux de stock
        Schema::table('niveaux_stock', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('depot_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();
        });

        // Mouvements de stock
        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('depot_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->restrictOnDelete();
        });

        // Réservations de stock
        Schema::table('reservations_stock', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('depot_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->restrictOnDelete();
        });

        // Paramètres de consommation
        Schema::table('parametres_consommation_stock', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('depot_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();
        });

        // Transferts de stock
        Schema::table('transferts_stock', function (Blueprint $table) {
            $table->foreign('depot_source_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();

            $table->foreign('depot_destination_id')
                ->references('id')->on('depots')
                ->restrictOnDelete();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->restrictOnDelete();
        });

        // Lignes des transferts
        Schema::table('lignes_transferts_stock', function (Blueprint $table) {
            $table->foreign('transfert_id')
                ->references('id')->on('transferts_stock')
                ->restrictOnDelete();

            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();
        });

        // Paramètres des produits par site
        Schema::table('parametres_produits_sites', function (Blueprint $table) {
            $table->foreign('produit_id')
                ->references('id')->on('produits')
                ->restrictOnDelete();

            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();
        });

        // Valeurs des champs personnalisés
        Schema::table('valeurs_champs_personnalises', function (Blueprint $table) {
            $table->foreign('champ_personnalise_id')
                ->references('id')->on('champs_personnalises')
                ->restrictOnDelete();
        });

        // Permissions associées aux rôles
        Schema::table('permission_role', function (Blueprint $table) {
            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->restrictOnDelete();

            $table->foreign('permission_id')
                ->references('id')->on('permissions')
                ->restrictOnDelete();
        });

        // Rôles associés aux utilisateurs
        Schema::table('utilisateur_role', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->restrictOnDelete();

            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();
        });

        // Sites autorisés pour les utilisateurs
        Schema::table('utilisateur_site', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('site_id')
                ->references('id')->on('sites')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Suppression des clés étrangères dans l'ordre inverse

        Schema::table('utilisateur_site', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['site_id']);
        });

        Schema::table('utilisateur_role', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['role_id']);
            $table->dropForeign(['site_id']);
        });

        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['permission_id']);
        });

        Schema::table('valeurs_champs_personnalises', function (Blueprint $table) {
            $table->dropForeign(['champ_personnalise_id']);
        });

        Schema::table('parametres_produits_sites', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['site_id']);
        });

        Schema::table('lignes_transferts_stock', function (Blueprint $table) {
            $table->dropForeign(['transfert_id']);
            $table->dropForeign(['produit_id']);
        });

        Schema::table('transferts_stock', function (Blueprint $table) {
            $table->dropForeign(['depot_source_id']);
            $table->dropForeign(['depot_destination_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('parametres_consommation_stock', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['depot_id']);
        });

        Schema::table('reservations_stock', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['depot_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['depot_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('niveaux_stock', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['depot_id']);
        });

        Schema::table('conversions_unites', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['unite_source_id']);
            $table->dropForeign(['unite_cible_id']);
        });

        Schema::table('historique_prix_achats', function (Blueprint $table) {
            $table->dropForeign(['produit_fournisseur_id']);
        });

        Schema::table('produits_fournisseurs', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
            $table->dropForeign(['fournisseur_id']);
        });

        Schema::table('produits', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropForeign(['categorie_id']);
            $table->dropForeign(['marque_id']);
            $table->dropForeign(['unite_id']);
        });

        Schema::table('contacts_fournisseurs', function (Blueprint $table) {
            $table->dropForeign(['fournisseur_id']);
        });

        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
        });

        Schema::table('depots', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
        });
    }
};
