<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use App\Models\Site;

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

}
