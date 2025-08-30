<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\AuteurUGB;

class SyncController extends Controller
{
public function auteurs()
{
try {
$response = Http::get('http://127.0.0.1:8000/api/auteurs');

        if ($response->failed()) {
            return redirect()->back()->with('error', '❌ Échec de la connexion à UAD.');
        }

        $auteurs = $response->json();

        foreach ($auteurs as $auteur) {
            AuteurUGB::updateOrCreate(
                ['idAut' => $auteur['idAut']],
                ['nom_auteur' => $auteur['nom_auteur']]
            );
        }

        return redirect()->back()->with('success', '✅ Auteurs synchronisés avec succès.');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', '⚠️ Erreur : ' . $e->getMessage());
    }
}


}