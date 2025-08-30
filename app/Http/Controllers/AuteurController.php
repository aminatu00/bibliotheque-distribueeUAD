<?php

namespace App\Http\Controllers;
use App\Models\Auteur;
use App\Models\AuteurUGB;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
public function index()
{
$auteursuad = Auteur::all();

// $auteurs = Auteur::all();
foreach ($auteursuad as $auteur) {
    $auteur->source = 'UAD';
}



$auteurs = $auteursuad = Auteur::all();
return view('auteurs.index', compact('auteurs'));
}

public function create()
{
    return view('auteurs.create');
}

public function store(Request $request)
{
    $request->validate([
        'nom_auteur' => 'required|string|max:100',
    ]);

    Auteur::create($request->all());
    return redirect()->route('auteurs.index')->with('success', 'Auteur ajouté.');
}

public function edit($id)
{
    $auteur = Auteur::findOrFail($id);
    return view('auteurs.edit', compact('auteur'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nom_auteur' => 'required|string|max:100',
    ]);

    $auteur = Auteur::findOrFail($id);
    $auteur->update($request->all());

    return redirect()->route('auteurs.index')->with('success', 'Auteur modifié.');
}

public function destroy($id)
{
    $auteur = Auteur::findOrFail($id);
    $auteur->delete();

    return redirect()->route('auteurs.index')->with('success', 'Auteur supprimé.');
}


}
