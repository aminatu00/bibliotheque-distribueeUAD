<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    protected $table = 'auteurs';
    protected $primaryKey = 'idAut';
    protected $fillable = ['nom_auteur'];
    protected $connection = 'mysql'; // UAD par défaut


       public function ouvrages()
    {
        return $this->hasMany(Ouvrage::class, 'idAut', 'idAut');
    }
}