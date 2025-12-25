<?php
// app/Models/Professeur.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Professeur extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'specialite',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    
    public function modules()
    {
        return $this->hasMany(Module::class, 'id_professeur');
    }

    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_professeur');
    }
}