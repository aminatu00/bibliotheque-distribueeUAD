<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\AuteurUGB;

class SyncAuteursFromUAD extends Command
{
    protected $signature = 'sync:auteurs';
    protected $description = 'Synchronise les auteurs depuis UAD';

    public function handle()
    {
        $this->info("Récupération des auteurs depuis UAD...");

        $response = Http::get('http://127.0.0.1:8000/api/auteurs');

        if ($response->failed()) {
            $this->error("Impossible de récupérer les auteurs");
            return 1;
        }

        $auteurs = $response->json();

        foreach ($auteurs as $auteur) {
            AuteurUGB::updateOrCreate(
                ['idAut' => $auteur['idAut']],
                ['nom_auteur' => $auteur['nom_auteur']]
            );
        }

        $this->info("Synchronisation terminée. Total: " . count($auteurs));
        return 0;
    }
}

