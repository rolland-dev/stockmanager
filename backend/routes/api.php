<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\FournisseurController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'permission:produits.consulter'])
    ->get('/sites/{site}/produits', [ProduitController::class, 'index']);

Route::middleware(['auth:sanctum', 'permission:produits.creer'])
    ->post('/sites/{site}/produits', [ProduitController::class, 'store']);

Route::middleware(['auth:sanctum', 'permission:produits.modifier'])
    ->put('/sites/{site}/produits/{produit}', [ProduitController::class, 'update']);

Route::middleware(['auth:sanctum', 'permission:produits.supprimer'])
    ->delete('/sites/{site}/produits/{produit}', [ProduitController::class, 'destroy']);

Route::middleware(['auth:sanctum', 'permission:fournisseurs.consulter'])
    ->get('/sites/{site}/fournisseurs', [FournisseurController::class, 'index']);

Route::middleware(['auth:sanctum', 'permission:fournisseurs.creer'])
    ->post('/sites/{site}/fournisseurs', [FournisseurController::class, 'store']);

Route::middleware(['auth:sanctum', 'permission:fournisseurs.modifier'])
    ->put('/sites/{site}/fournisseurs/{fournisseur}', [FournisseurController::class, 'update']);

Route::middleware(['auth:sanctum', 'permission:fournisseurs.supprimer'])
    ->delete('/sites/{site}/fournisseurs/{fournisseur}', [FournisseurController::class, 'destroy']);