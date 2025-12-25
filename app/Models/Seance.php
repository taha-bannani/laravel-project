<?php
// app/Models/Seance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'jour',
        'heure_debut',
        'heure_fin',
        'id_module',
        'id_professeur',
        'id_groupe',
        'id_salle',
    ];

    protected $casts = [
        'jour' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];

    
    public function module()
    {
        return $this->belongsTo(Module::class, 'id_module');
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class, 'id_professeur');
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class, 'id_groupe');
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class, 'id_salle');
    }
}