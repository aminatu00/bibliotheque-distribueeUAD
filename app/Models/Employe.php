<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $table = 'employes';
    protected $primaryKey = 'idEmp';
    protected $fillable = ['nom', 'adresse', 'statut', 'bibliotheque'];
    protected $connection = 'mysql'; // UAD
}