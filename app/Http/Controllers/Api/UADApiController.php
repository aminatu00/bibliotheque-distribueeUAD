<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ouvrage;
use App\Models\Pret; // modèle emprunt UAD

class UADApiController extends Controller
{

    public function ouvragesParIds(Request $request)
{
    $ids = explode(',', $request->query('ids', ''));

    $ouvrages = Ouvrage::whereIn('idOuv', $ids)->get(['idOuv', 'titre','image']);

    return response()->json($ouvrages);
}

   // Ce code est à modifier dans UADApiController
public function empruntDepuisUGB(Request $request)
{
    $validated = $request->validate([
        'idEtud' => 'required|integer',
        'idOuv' => 'required|integer',
    ]);

    $ouvrage = Ouvrage::find($validated['idOuv']);

    if (!$ouvrage || $ouvrage->stock <= 0) {
        return response()->json(['message' => 'Ouvrage indisponible ou introuvable'], 404);
    }

    // Ne pas enregistrer de prêt ici
    $ouvrage->decrement('stock');

    return response()->json(['message' => 'Stock mis à jour à UAD.']);
}

    public function tousLesOuvrages()
{
    $ouvrages = Ouvrage::with('auteur')->get();

    $ouvrages = $ouvrages->map(function ($ouvrage) {
        return [
            'idOuv' => $ouvrage->idOuv,
            'titre' => $ouvrage->titre,
            'editeur' => $ouvrage->editeur,
            'annee' => $ouvrage->annee,
            'domaine' => $ouvrage->domaine,
            'stock' => $ouvrage->stock,
            'nom_auteur' => $ouvrage->auteur->nom_auteur ?? 'Auteur inconnu',
            'site' => 'UGB', // ou 'UAD' si c’est le cas
             'image' => $ouvrage->image 
                ? asset('storage/' . $ouvrage->image) 
                : null,
        ];
    });

    return response()->json($ouvrages);
}

}
