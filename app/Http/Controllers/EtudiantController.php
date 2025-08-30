<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\EtudiantUGB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Ouvrage;
use App\Models\OuvrageUGB;
use App\Models\Pret;
use Illuminate\Support\Facades\Http;



class EtudiantController extends Controller
{



public function dashboard()
{
    $etudiant = Etudiant::find(session('etudiant_uad'));
    return view('etudiantsuad.dashboard', compact('etudiant'));
}

public function bibliotheque()
{
    // Ouvrages locaux (UAD)
    $ouvragesUAD = Ouvrage::where('stock', '>', 0)
        ->with('auteur')
        ->get()
        ->map(function ($item) {
            $item->site = 'UAD';
            return $item;
        });

    // Ouvrages distants (UGB)
    try {
        $response = Http::get(env('UGB_API_URL') . '/api/ouvrages');

        if ($response->successful()) {
            $ouvragesUGB = collect($response->json())->map(function ($item) {
                $ouvrage = new \stdClass();
                $ouvrage->idOuv        = $item['idOuv'] ?? null;
                $ouvrage->titre        = $item['titre'] ?? '';
                $ouvrage->nom_auteur   = $item['nom_auteur'] ?? '';
                $ouvrage->editeur      = $item['editeur'] ?? '';
                $ouvrage->annee        = $item['annee'] ?? '';
                $ouvrage->domaine      = $item['domaine'] ?? '';
                $ouvrage->stock        = $item['stock'] ?? 0;
                $ouvrage->site         = 'UGB';
                $ouvrage->image        = $item['image'] ?? null;
                return $ouvrage;
            });
        } else {
            $ouvragesUGB = collect();
        }
    } catch (\Exception $e) {
        $ouvragesUGB = collect();
    }

    $ouvrages = $ouvragesUAD->concat($ouvragesUGB);
    $etudiant = Etudiant::find(session('etudiant_uad'));

    return view('etudiantsuad.bibliotheque', compact('ouvrages', 'etudiant'));
}


public function emprunter(Request $request)
{
    $etudiant = Etudiant::find(session('etudiant_uad'));

    if (!$etudiant) {
        return redirect()->route('login.uad.form')->withErrors(['message' => 'Session expirée.']);
    }

    if ($etudiant->nbreEmprunts >= 3) {
        return back()->withErrors(['message' => 'Limite d’emprunts atteinte.']);
    }

    $idOuv = $request->input('idOuv');
    $site = $request->input('site');

    if ($site === 'UAD') {
        $ouvrage = Ouvrage::find($idOuv);

        if (!$ouvrage || $ouvrage->stock <= 0) {
            return back()->withErrors(['message' => 'Ouvrage indisponible ou introuvable.']);
        }

        Pret::create([
            'idOuv' => $ouvrage->idOuv,
            'idEtud' => $etudiant->idEtud,
            'date_emprunt' => now(),
            'site' => 'UAD',
        ]);

        $etudiant->increment('nbreEmprunts');
        $ouvrage->decrement('stock');

        return redirect()->route('bibliotheque.uad')->with('success', 'Emprunt effectué à UAD !');

    } elseif ($site === 'UGB') {
        $response = Http::post(env('UGB_API_URL') . '/api/maj-stock', [
            'idOuv' => $idOuv,
        ]);

        if ($response->successful()) {
            Pret::create([
                'idOuv' => $idOuv,
                'idEtud' => $etudiant->idEtud,
                'date_emprunt' => now(),
                'site' => 'UGB',
            ]);

            $etudiant->increment('nbreEmprunts');

            return redirect()->route('bibliotheque.uad')->with('success', 'Emprunt effectué via UGB !');
        }

        return back()->withErrors([
            'message' => 'Erreur UGB [' . $response->status() . '] : ' . $response->body()
        ]);
    }

    return back()->withErrors(['message' => 'Source invalide.']);
}



    // 🔐 Connexion étudiant
public function login(Request $request)
{
    $etudiant = Etudiant::where('identifiant', $request->identifiant)->first();

    if ($etudiant && Hash::check($request->password, $etudiant->password)) {
        session(['etudiant_uad' => $etudiant->idEtud]); // ✅ ceci !
        return redirect()->route('dashboard.uad');
    }

    return back()->withErrors(['identifiant' => 'Identifiant ou mot de passe incorrect.']);
}



    // 📄 Liste des étudiants UAD + UGB
    public function indexAll()
    {
        $uad = Etudiant::all();
    

        return view('etudiantsuad.index', compact('uad'));
    }

     public function index()
    {
        $uad = Etudiant::all();

        return view('etudiantsuad.index', compact('uad'));
    }

    // ➕ Formulaire de création
    public function create()
    {
        return view('etudiantsuad.create');
    }

    // 💾 Enregistrer un nouvel étudiant UAD
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'adresse' => 'nullable|string',
            'specialite' => 'nullable|string',
            'identifiant' => 'required|unique:etudiants,identifiant',
        ]);

        Etudiant::create([
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'universite' => 'UAD',
            'specialite' => $request->specialite,
            'identifiant' => $request->identifiant,
            'password' => Hash::make('uad' . date('Y')),
            'nbreEmprunts' => 0,
        ]);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant ajouté avec succès !');
    }

    // ✏️ Formulaire d’édition
    public function edit($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('etudiantsuad.edit', compact('etudiant'));
    }

    // 🛠️ Mise à jour
    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'adresse' => 'nullable|string',
            'specialite' => 'nullable|string',
            'nbreEmprunts' => 'nullable|integer',
        ]);

        $etudiant->update($request->all());

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour avec succès !');
    }

    // 🗑️ Supprimer un étudiant
    public function destroy($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();

        return redirect()->route('etudiantsuad.index')->with('success', 'Étudiant supprimé avec succès !');
    }


public function mesEmprunts()
{
    $etudiant = Etudiant::find(session('etudiant_uad'));

    $prets = Pret::where('idEtud', $etudiant->idEtud)->get();

    $pretsUad = $prets->where('site', 'UAD');
    $pretsUgb = $prets->where('site', 'UGB');

    // Charger ouvrages UAD
    $pretsUad->load('ouvrage');

    // Récupérer ouvrages UGB via API
    $idsUgb = $pretsUgb->pluck('idOuv')->unique()->toArray();
    $ouvragesUgb = collect();

    if (!empty($idsUgb)) {
        try {
            $response = Http::get(env('UGB_API_URL') . '/api/ouvrages-par-ids', [
                'ids' => implode(',', $idsUgb)
            ]);

            if ($response->successful()) {
                $ouvragesUgb = collect($response->json());
            }
        } catch (\Exception $e) {
            // Logger si besoin
        }
    }

    // Associer titre pour prêts UGB
    foreach ($pretsUgb as $pret) {
        $data = $ouvragesUgb->firstWhere('idOuv', $pret->idOuv);
      $pret->ouvrage = (object)[
    'titre' => $data['titre'] ?? 'Inconnu',
    'image' => $data['image'] ?? null,
];

    }

    $prets = $pretsUad->concat($pretsUgb);

    return view('etudiantsuad.mes-emprunts', compact('etudiant', 'prets'));
}



}
