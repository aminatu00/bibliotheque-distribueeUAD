<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiants';
    protected $primaryKey = 'idEtud';
    protected $fillable = ['nom', 'adresse', 'universite', 'specialite', 'nbreEmprunts','identifiant', 'password'];
    protected $connection = 'mysql'; // UAD


    public function prets()
{
    return $this->hasMany(Pret::class, 'idEtud', 'idEtud');
}

}