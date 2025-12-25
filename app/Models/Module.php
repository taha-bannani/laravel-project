<?php
// app/Models/Module.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'coefficient',
        'id_professeur',
    ];

   
    public function professeur()
    {
        return $this->belongsTo(Professeur::class, 'id_professeur');
    }

    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_module');
    }
}