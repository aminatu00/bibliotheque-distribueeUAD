<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ouvrage extends Model
{
    protected $table = 'ouvrages';
    protected $primaryKey = 'idOuv';
    protected $fillable = ['titre', 'idAut', 'editeur', 'annee', 'domaine', 'stock', 'site','image'];
    protected $connection = 'mysql'; // UAD

    // public function auteur()
    // {
    //     return $this->belongsTo(Auteur::class, 'idAut');
    // }
      public function auteur()
    {
        return $this->belongsTo(Auteur::class, 'idAut', 'idAut');
        // idAut = clé étrangère dans ouvrages
        // idAut = clé primaire dans auteurs_ugb
    }
}