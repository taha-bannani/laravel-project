<?php
// app/Models/Groupe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'niveau',
        'nombre_etudiant',
    ];

   
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'id_groupe');
    }

    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_groupe');
    }
}