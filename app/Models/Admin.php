<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable = ['username', 'role', 'password'];

    protected $hidden = ['password'];

    protected $guard = 'admin'; // Pour l'auth guard personnalisée
}

