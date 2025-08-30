<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pret;
use App\Models\Etudiant;
use App\Models\Ouvrage;
use Illuminate\Support\Facades\Http;


class PretController extends Controller
{

public function index()
{
    $prets = Pret::with('etudiant')->get();

   foreach ($prets as $pret) {
    if ($pret->site === 'UAD') {
        $ouvrage = \App\Models\Ouvrage::find($pret->idOuv);
        $pret->setAttribute('titre', $ouvrage?->titre ?? 'Inconnu (UAD)');
    } elseif ($pret->site === 'UGB') {
        try {
            $response = Http::get(env('UGB_API_URL') . '/api/ouvrage/' . $pret->idOuv);
            if ($response->successful()) {
                $data = $response->json();
                $pret->setAttribute('titre', $data['titre'] ?? 'Inconnu (UGB)');
            } else {
                $pret->setAttribute('titre', 'Erreur API (UGB)');
            }
        } catch (\Exception $e) {
            $pret->setAttribute('titre', 'Erreur connexion UGB');
        }
    }
}

    return view('prets.index', compact('prets'));
}


public function create()
{
    $etudiants = Etudiant::all();
    $ouvrages = Ouvrage::where('stock', '>', 0)->get();
    return view('prets.create', compact('etudiants', 'ouvrages'));
}

public function store(Request $request)
{
    $request->validate([
        'idOuv' => 'required|exists:ouvrages,idOuv',
        'idEtud' => 'required|exists:etudiants,idEtud',
        'date_emprunt' => 'required|date',
    ]);

    $etudiant = Etudiant::findOrFail($request->idEtud);

    // Vérifier la limite d'emprunt (par ex. 3)
    if ($etudiant->nbreEmprunts >= 3) {
        return back()->withErrors(['emprunts' => 'Limite d’emprunts atteinte. Retournez un livre avant d’en emprunter un autre.']);
    }

    $ouvrage = Ouvrage::findOrFail($request->idOuv);
    if ($ouvrage->stock <= 0) {
        return back()->withErrors(['stock' => 'Stock insuffisant']);
    }

    // Créer le prêt
    Pret::create($request->all());

    // Mise à jour stock et emprunts
    $ouvrage->decrement('stock');
    $etudiant->increment('nbreEmprunts');

    return redirect()->route('prets.index')->with('success', 'Prêt enregistré.');
}


// public function edit($id)
// {
//     $pret = Pret::findOrFail($id);
//     return view('prets.edit', compact('pret'));
// }

public function update(Request $request, $id)
{
    $pret = Pret::findOrFail($id);

    // Empêche de retraiter un prêt déjà retourné
    if ($pret->date_retour) {
        return redirect()->route('prets.index')->with('success', 'Ce prêt a déjà été retourné.');
    }

    // Définir la date de retour à maintenant
    $pret->date_retour = now();
    $pret->save();

    // Mettre à jour le stock selon la provenance (UAD ou UGB)
    if ($pret->site === 'UAD') {
        $ouvrage = \App\Models\Ouvrage::find($pret->idOuv);
        if ($ouvrage) {
            $ouvrage->increment('stock');
        }
    } elseif ($pret->site === 'UGB') {
        try {
            $response = \Illuminate\Support\Facades\Http::post(env('UGB_API_URL') . '/api/retourner', [
                'idOuv' => $pret->idOuv,
            ]);
            if (!$response->successful()) {
                return back()->withErrors(['Erreur API UGB: ' . $response->status()]);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['Erreur de communication avec UGB.']);
        }
    }

    // Diminuer le nombre de livres empruntés de l’étudiant
    $etudiant = \App\Models\Etudiant::find($pret->idEtud);
    if ($etudiant && $etudiant->nbreEmprunts > 0) {
        $etudiant->decrement('nbreEmprunts');
    }

    return redirect()->route('prets.index')->with('success', 'Prêt marqué comme retourné.');
}

public function destroy($id)
{
    $pret = Pret::findOrFail($id);
    $pret->delete();
    return redirect()->route('prets.index')->with('success', 'Prêt supprimé.');
}


}