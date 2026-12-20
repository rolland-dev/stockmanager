<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;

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