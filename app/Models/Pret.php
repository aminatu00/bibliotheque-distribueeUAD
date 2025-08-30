<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * @property string $titre
 * @property string $site
 */


class Pret extends Model
{
    protected $table = 'prets';
    protected $primaryKey = 'idPret';
    protected $fillable = ['idOuv', 'idEtud', 'date_emprunt', 'date_retour','site'];
    protected $connection = 'mysql'; // UAD


        // Ajoute cette propriété pour caster les dates en objets Carbon automatiquement
    protected $casts = [
        'date_emprunt' => 'datetime',
        'date_retour' => 'datetime',
    ];

   // Modèle Pret
public function ouvrage()
{
    return $this->belongsTo(Ouvrage::class, 'idOuv', 'idOuv');
}

public function etudiant()
{
    return $this->belongsTo(Etudiant::class, 'idEtud', 'idEtud');
}

}