<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    
    public function index(Request $request)
    {
        $user = $request->user();

        // Vérifier la permission de consultation
        if (!$user->possedePermission('produits.consulter')) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n’avez pas la permission de consulter les produits.',
            ], 403);
        }

        // Préparer la requête des produits
        $requete = Produit::with([
            'categorie',
            'marque',
            'unite'
        ]);

        // Vérifier si l'utilisateur possède le rôle ADMIN global
        $administrateurGlobal = $user->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Si l'utilisateur n'est pas administrateur global,
        // limiter les produits aux sites autorisés et aux produits communs
        if (!$administrateurGlobal) {
            $siteIds = $user->sites()->pluck('sites.id');

            $requete->where(function ($query) use ($siteIds) {
                $query->whereNull('site_id')
                    ->orWhereIn('site_id', $siteIds);
            });
        }

        $produits = $requete->get();

        return response()->json([
            'success' => true,
            'data' => $produits
        ]);
    }

}
