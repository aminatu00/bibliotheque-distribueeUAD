<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auteur;

class AuteurApiController extends Controller
{
    public function index()
    {
        $auteurs = Auteur::all();
        return response()->json($auteurs);
    }
}
