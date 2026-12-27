<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Site;
use App\Models\Depot;
use App\Models\User;

class DonneesInitialesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'code' => 'ADMIN',
                'nom' => 'Administrateur',
                'description' => 'Administrateur global de StockManager',
                'actif' => true,
            ],
            [
                'code' => 'GESTIONNAIRE',
                'nom' => 'Gestionnaire',
                'description' => 'Gestionnaire de site',
                'actif' => true,
            ],
            [
                'code' => 'MAGASINIER',
                'nom' => 'Magasinier',
                'description' => 'Gestionnaire des opérations de stock',
                'actif' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['code' => $role['code']],
                $role
            );
        }


        $permissions = [
            // Produits
            ['code' => 'produits.consulter', 'nom' => 'Consulter les produits', 'module' => 'produits'],
            ['code' => 'produits.creer', 'nom' => 'Créer un produit', 'module' => 'produits'],
            ['code' => 'produits.modifier', 'nom' => 'Modifier un produit', 'module' => 'produits'],
            ['code' => 'produits.supprimer', 'nom' => 'Supprimer un produit', 'module' => 'produits'],

            // Fournisseurs
            ['code' => 'fournisseurs.consulter', 'nom' => 'Consulter les fournisseurs', 'module' => 'fournisseurs'],
            ['code' => 'fournisseurs.creer', 'nom' => 'Créer un fournisseur', 'module' => 'fournisseurs'],
            ['code' => 'fournisseurs.modifier', 'nom' => 'Modifier un fournisseur', 'module' => 'fournisseurs'],
            ['code' => 'fournisseurs.supprimer', 'nom' => 'Supprimer un fournisseur', 'module' => 'fournisseurs'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['code' => $permission['code']],
                [
                    'nom' => $permission['nom'],
                    'module' => $permission['module'],
                    'description' => 'Autorise à effectuer cette opération.',
                    'actif' => true,
                ]
            );
        }
        $administrateur = Role::where('code', 'ADMIN')->first();

        $administrateur->permissions()->sync(
            Permission::pluck('id')->toArray()
        );

        $site = Site::where('code', 'SITE001')->first();

        if (!$site) {
            $site = Site::create([
                'nom' => 'Site principal',
                'code' => 'SITE001',
                'adresse' => '',
                'telephone' => '',
                'email' => '',
                'actif' => true,
            ]);
        }

        Depot::firstOrCreate(
            [
                'site_id' => $site->id,
                'code' => 'DEP-001',
            ],
            [
                'nom' => 'Dépôt principal',
                'adresse' => '',
                'actif' => true,
            ]
        );
        
        $emailAdmin = env('ADMIN_EMAIL');
        $motDePasseAdmin = env('ADMIN_PASSWORD');

        if (!$emailAdmin || !$motDePasseAdmin) {
            throw new \RuntimeException(
                'ADMIN_EMAIL et ADMIN_PASSWORD doivent être définis dans .env.'
            );
        }

        $utilisateurAdmin = User::firstOrCreate(
            ['email' => $emailAdmin],
            [
                'name' => 'Administrateur',
                'password' => $motDePasseAdmin,
            ]
        );

        $utilisateurAdmin->sites()->syncWithoutDetaching([$site->id]);

        $utilisateurAdmin->roles()->syncWithoutDetaching([
            $administrateur->id => ['site_id' => null],
        ]);
    }

}
