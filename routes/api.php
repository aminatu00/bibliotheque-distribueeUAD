<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuteurApiController;
use App\Http\Controllers\Api\UADApiController;
use App\Http\Controllers\API\EtudiantApiController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/auteurs', [AuteurApiController::class, 'index']);



Route::post('/uad/emprunter', [UADApiController::class, 'empruntDepuisUGB']);
Route::get('/uad/ouvrages', [UADApiController::class, 'tousLesOuvrages']);


Route::get('/etudiants', [EtudiantApiController::class, 'index']);

Route::get('/uad/ouvrages-par-ids', [UADApiController::class, 'ouvragesParIds']);


// UAD : routes/api.php
Route::post('/uad/retourner', function (Request $request) {
    $ouvrage = \App\Models\Ouvrage::find($request->idOuv);

    if (!$ouvrage) {
        return response()->json(['message' => 'Ouvrage introuvable'], 404);
    }

    $ouvrage->increment('stock');

    return response()->json(['message' => 'Stock mis à jour'], 200);
});


Route::get('/uads/ouvrage/{id}', function ($id) {
    $ouvrage = \App\Models\Ouvrage::find($id);
    if (!$ouvrage) {
        return response()->json(['message' => 'Introuvable'], 404);
    }

    return response()->json([
        'idOuv' => $ouvrage->idOuv,
        'titre' => $ouvrage->titre,
        // tu peux ajouter plus de champs ici si besoin
    ]);
});

Route::get('/auteurs', [EtudiantApiController::class, 'indexAut']);
