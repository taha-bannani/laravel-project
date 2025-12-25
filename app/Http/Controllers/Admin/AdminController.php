<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Salle;
use App\Models\Seance;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'professeurs' => Professeur::count(),
            'groupes' => Groupe::count(),
            'modules' => Module::count(),
            'salles' => Salle::count(),
            'seances' => Seance::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}