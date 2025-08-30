<?php



namespace App\Http\Controllers;

use App\Models\EtudiantUGB;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;  

class AdminController extends Controller
{
// pour appeler API UGB
// pour appeler l'API UGB

public function allEtudiants()
{
    // 1. Récupérer les étudiants UAD depuis la base locale
    $etudiantsUAD = Etudiant::all()->map(function ($etudiant) {
        $etudiant->id = $etudiant->id ?? null;

        $etudiant->universite = 'UAD';  // ajouter le champ université
        return $etudiant;
    });

    // 2. Récupérer les étudiants UGB via l'API (à adapter selon ton API)
    $response = Http::get(env('UGB_API_URL') . '/api/etudiants');

    $etudiantsUGB = collect();

    if ($response->successful()) {
        $data = $response->json();

        // Transformer les données API UGB en objets avec les mêmes champs que UAD
        $etudiantsUGB = collect($data)->map(function ($etudiant) {
          return (object) [
            'identifiant' => $etudiant['identifiant'] ?? 'identifiant inconnu',
    'nom' => $etudiant['nom'] ?? 'Nom inconnu',
    'adresse' => $etudiant['adresse'] ?? 'Adresse inconnue',
    'universite' => 'UGB',
    'specialite' => $etudiant['specialite'] ?? 'N/A',
    'nbreEmprunts' => $etudiant['nbreEmprunts'] ?? 0,
];

        });
    }

    // 3. Fusionner les deux collections
    $allEtudiants = $etudiantsUAD->concat($etudiantsUGB);

    // 4. Passer à la vue
    return view('admin.all-etudiants', ['etudiants' => $allEtudiants]);
}


}
