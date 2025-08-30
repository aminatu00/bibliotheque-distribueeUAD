<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ouvrage;
use App\Models\Auteur;
use App\Models\AuteurUGB;
use Illuminate\Support\Facades\Http; // tout en haut du fichier

use Illuminate\Support\Facades\Log;


class OuvrageController extends Controller
{
    public function index()
{
$ouvrages = Ouvrage::with('auteur')->get();
return view('ouvrages.index', compact('ouvrages'));
}






public function create()
{
    // Récupération des auteurs UAD (locaux)
    $auteursUad = Auteur::all()->map(function ($auteur) {
        $auteur->source = 'UAD';
        return $auteur;
    });

    // Récupération des auteurs UGB (API)
    // $auteursUgb = collect();

    // $apiUrl = env('UGB_API_URL');

    // if (!$apiUrl) {
    //     Log::error("UGB_API_URL n'est pas défini dans .env");
    // } else {
    //     try {
    //         $response = Http::timeout(5)->get($apiUrl . '/api/auteurs');
    //         if ($response->successful()) {
    //             $json = $response->json();
    //             if (is_array($json)) {
    //                 $auteursUgb = collect($json)->map(function ($item) {
    //                     if (isset($item['idAut']) && isset($item['nom_auteur'])) {
    //                         return (object) [
    //                             'idAut' => $item['idAut'],
    //                             'nom_auteur' => $item['nom_auteur'],
    //                             'source' => 'UGB',
    //                         ];
    //                     }
    //                     return null;
    //                 })->filter();
    //             }
    //         } else {
    //             Log::error("Erreur HTTP API UGB: " . $response->status());
    //         }
    //     } catch (\Exception $e) {
    //         Log::error("Exception lors de la requête API UGB: " . $e->getMessage());
    //     }
    // }

    // Fusionner les collections
    // $auteurs = $auteursUad->concat($auteursUgb);
        $auteurs = $auteursUad;


    // Debug - vérifie bien que tu as les 2 listes
    // dd($auteurs);

    return view('ouvrages.create', compact('auteurs'));
}




public function store(Request $request)
{
    $data = $request->validate([
        'titre' => 'required|string',
        'idAut' => 'required|exists:auteurs,idAut',
        'editeur' => 'nullable|string',
        'annee' => 'nullable|string',
        'domaine' => 'nullable|string',
        'stock' => 'required|integer',
        'site' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('ouvrages', 'public');
    }

    Ouvrage::create($data);

    return redirect()->route('ouvrages.index')->with('success', 'Ouvrage ajouté avec image !');
}



public function edit($id)
{
    $ouvrage = Ouvrage::findOrFail($id);
    $auteurs = Auteur::all();
    return view('ouvrages.edit', compact('ouvrage', 'auteurs'));
}

public function update(Request $request, $id)
{
    $ouvrage = Ouvrage::findOrFail($id);

    $data = $request->validate([
        'titre' => 'required|string',
        'idAut' => 'required|exists:auteurs,idAut',
        'editeur' => 'nullable|string',
        'annee' => 'nullable|string',
        'domaine' => 'nullable|string',
        'stock' => 'required|integer',
        'site' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('ouvrages', 'public');
    }

    $ouvrage->update($data);

    return redirect()->route('ouvrages.index')->with('success', 'Ouvrage mis à jour avec image !');
}


public function destroy($id)
{
    $ouvrage = Ouvrage::findOrFail($id);
    $ouvrage->delete();
    return redirect()->route('ouvrages.index')->with('success', 'Ouvrage supprimé.');
}




}
