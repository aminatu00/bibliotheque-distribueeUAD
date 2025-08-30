<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;

class EmployeController extends Controller
{
public function index()
{
$employes = Employe::all();
return view('employes.index', compact('employes'));
}

public function create()
{
    return view('employes.create');
}

public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string',
        'adresse' => 'nullable|string',
        'statut' => 'nullable|string',
        'bibliotheque' => 'required|string',
    ]);

    Employe::create($request->all());
    return redirect()->route('employes.index')->with('success', 'Employé ajouté');
}

public function edit($id)
{
    $employe = Employe::findOrFail($id);
    return view('employes.edit', compact('employe'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nom' => 'required|string',
        'adresse' => 'nullable|string',
        'statut' => 'nullable|string',
        'bibliotheque' => 'required|string',
    ]);

    $employe = Employe::findOrFail($id);
    $employe->update($request->all());

    return redirect()->route('employes.index')->with('success', 'Employé mis à jour');
}

public function destroy($id)
{
    $employe = Employe::findOrFail($id);
    $employe->delete();

    return redirect()->route('employes.index')->with('success', 'Employé supprimé');
}


}