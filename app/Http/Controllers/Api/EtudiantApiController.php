<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use Illuminate\Http\Request;





use App\Models\Auteur;
use Illuminate\Http\JsonResponse;


class EtudiantApiController extends Controller
{
 public function index()
{
    $etudiants = Etudiant::all()->map(function ($etudiant) {
        return [
             'identifiant' => $etudiant->identifiant,
            'nom' => $etudiant->nom,
            'adresse' => $etudiant->adresse,
            'specialite' => $etudiant->specialite,
            'nbreEmprunts' => $etudiant->prets()->count(),
        ];
    });

    return response()->json($etudiants);
}

  public function indexAut(): JsonResponse
    {
        $auteurs = Auteur::select('idAut', 'nom_auteur')->get();

        return response()->json($auteurs);
    }

}
