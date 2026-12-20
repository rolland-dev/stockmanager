<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use App\Models\Site;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    
    public function index(Request $request)
    {
        // Récupérer l'identifiant du site demandé
        $siteId = $request->route('site');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        // Récupérer les produits communs et ceux du site demandé
        $produits = Produit::with([
            'categorie',
            'marque',
            'unite'
        ])
        ->where(function ($query) use ($siteId) {
            $query->whereNull('site_id')
                ->orWhere('site_id', $siteId);
        })
        ->get();

        return response()->json([
            'success' => true,
            'data' => $produits
        ]);
    }

    public function store(Request $request)
    {
        $siteId = $request->route('site');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        // Vérifier si l'utilisateur est administrateur global
        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Déterminer si le produit doit être commun
        $commun = $request->boolean('commun');

        if ($commun && !$administrateurGlobal) {
            return response()->json([
                'success' => false,
                'message' => 'Seul un administrateur global peut créer un produit commun.',
            ], 403);
        }

        // Validation des données
        $donnees = $request->validate([
            'reference' => [
                'required',
                'string',
                'max:100',
                'unique:produits,reference',
            ],

            'code_barres' => [
                'nullable',
                'string',
                'max:100',
                'unique:produits,code_barres',
            ],

            'designation' => [
                'required',
                'string',
                'max:191',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'categorie_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('actif', true),
            ],

            'marque_id' => [
                'nullable',
                'integer',
                Rule::exists('marques', 'id')->where('actif', true),
            ],

            'unite_id' => [
                'required',
                'integer',
                Rule::exists('unites', 'id')->where('actif', true),
            ],

            'prix_achat' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'prix_vente' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'actif' => [
                'sometimes',
                'boolean',
            ],

            'commun' => [
                'sometimes',
                'boolean',
            ],
        ]);

        // Déterminer le propriétaire du produit
        $donnees['site_id'] = $commun ? null : $siteId;
        unset($donnees['commun']);

        // Création du produit
        $produit = Produit::create($donnees);

        return response()->json([
            'success' => true,
            'message' => 'Produit créé avec succès.',
            'data' => $produit->load([
                'categorie',
                'marque',
                'unite',
            ]),
        ], 201);
    }


    public function update(Request $request)
    {
        $siteId = $request->route('site');
        $produitId = $request->route('produit');

        // Vérifier l'identifiant du site
        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        // Vérifier l'identifiant du produit
        if (!ctype_digit((string) $produitId) || (int) $produitId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de produit invalide.',
            ], 400);
        }

        $produit = Produit::find((int) $produitId);

        if (!$produit) {
            return response()->json([
                'success' => false,
                'message' => 'Le produit demandé n’existe pas.',
            ], 404);
        }

        // Vérifier si l'utilisateur est administrateur global
        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Vérifier le propriétaire du produit
        if ($produit->site_id === null) {
            if (!$administrateurGlobal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Seul un administrateur global peut modifier un produit commun.',
                ], 403);
            }
        } elseif ((int) $produit->site_id !== $siteId) {
            return response()->json([
                'success' => false,
                'message' => 'Ce produit n’appartient pas au site demandé.',
            ], 403);
        }

        // Valider les données à modifier
        $donnees = $request->validate([
            'reference' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('produits', 'reference')->ignore($produit->id),
            ],

            'code_barres' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
                Rule::unique('produits', 'code_barres')->ignore($produit->id),
            ],

            'designation' => [
                'sometimes',
                'required',
                'string',
                'max:191',
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'categorie_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('actif', true),
            ],

            'marque_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('marques', 'id')->where('actif', true),
            ],

            'unite_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('unites', 'id')->where('actif', true),
            ],

            'prix_achat' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'prix_vente' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'actif' => [
                'sometimes',
                'boolean',
            ],
        ]);

        // Mettre à jour le produit
        $produit->update($donnees);

        return response()->json([
            'success' => true,
            'message' => 'Produit modifié avec succès.',
            'data' => $produit->load([
                'categorie',
                'marque',
                'unite',
            ]),
        ]);
    }

    public function destroy(Request $request)
    {
        $siteId = $request->route('site');
        $produitId = $request->route('produit');

        // Vérifier l'identifiant du site
        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        // Vérifier l'identifiant du produit
        if (!ctype_digit((string) $produitId) || (int) $produitId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de produit invalide.',
            ], 400);
        }

        $produit = Produit::find((int) $produitId);

        if (!$produit) {
            return response()->json([
                'success' => false,
                'message' => 'Le produit demandé n’existe pas.',
            ], 404);
        }

        // Vérifier si l'utilisateur est administrateur global
        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Vérifier le propriétaire du produit
        if ($produit->site_id === null) {
            if (!$administrateurGlobal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Seul un administrateur global peut supprimer un produit commun.',
                ], 403);
            }
        } elseif ((int) $produit->site_id !== $siteId) {
            return response()->json([
                'success' => false,
                'message' => 'Ce produit n’appartient pas au site demandé.',
            ], 403);
        }

        // Vérifier si le produit possède un historique de stock
        
        $relationsUtilisees = [
            'mouvements' => 'un historique de stock',
            'niveauxStock' => 'des niveaux de stock',
            'reservations' => 'des réservations',
            'lignesTransferts' => 'des lignes de transfert',
            'fournisseurs' => 'des associations fournisseurs',
            'parametresSites' => 'des paramètres par site',
            'parametresConsommation' => 'des paramètres de consommation',
        ];

        foreach ($relationsUtilisees as $relation => $description) {
            if ($produit->$relation()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => "Ce produit possède {$description}. Sa suppression est interdite. Vous pouvez le désactiver.",
                ], 409);
            }
        }


        // Supprimer le produit
        $produit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produit supprimé avec succès.',
        ]);
    }
}
