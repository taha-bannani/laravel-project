<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\ProfesseurAuthController;
use App\Http\Controllers\Auth\EtudiantAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProfesseurController;
use App\Http\Controllers\Admin\GroupeController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\SalleController;
use App\Http\Controllers\Admin\SeanceController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification - Administrateur
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Routes protégées pour admin
    Route::middleware(['auth:administrateur'])->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        Route::resource('professeurs', ProfesseurController::class)->names('admin.professeurs');
        Route::resource('groupes', GroupeController::class)->names('admin.groupes');
        Route::resource('modules', ModuleController::class)->names('admin.modules');
        Route::resource('salles', SalleController::class)->names('admin.salles');
        Route::resource('seances', SeanceController::class)->names('admin.seances');
        
        // Calendrier global
        Route::get('calendrier', [SeanceController::class, 'calendar'])->name('admin.calendar');
    });
});

// Routes d'authentification - Professeur
Route::prefix('professeur')->group(function () {
    Route::get('login', [ProfesseurAuthController::class, 'showLoginForm'])->name('professeur.login');
    Route::post('login', [ProfesseurAuthController::class, 'login']);
    Route::post('logout', [ProfesseurAuthController::class, 'logout'])->name('professeur.logout');

    // Routes protégées pour professeur
    Route::middleware(['auth:professeur'])->group(function () {
        Route::get('dashboard', function () {
            $professeur = auth('professeur')->user();
            $seances = $professeur->seances()
                ->with(['module', 'groupe', 'salle'])
                ->orderBy('jour')
                ->orderBy('heure_debut')
                ->get();
            
            return view('professeur.dashboard', compact('professeur', 'seances'));
        })->name('professeur.dashboard');
    });
});

// Routes d'authentification - Étudiant
Route::prefix('etudiant')->group(function () {
    Route::get('login', [EtudiantAuthController::class, 'showLoginForm'])->name('etudiant.login');
    Route::post('login', [EtudiantAuthController::class, 'login']);
    Route::post('logout', [EtudiantAuthController::class, 'logout'])->name('etudiant.logout');

    // Routes protégées pour étudiant
    Route::middleware(['auth:etudiant'])->group(function () {
        Route::get('dashboard', function () {
            $etudiant = auth('etudiant')->user();
            $groupe = $etudiant->groupe;
            $seances = $groupe->seances()
                ->with(['module', 'professeur', 'salle'])
                ->orderBy('jour')
                ->orderBy('heure_debut')
                ->get();
            
            return view('etudiant.dashboard', compact('etudiant', 'groupe', 'seances'));
        })->name('etudiant.dashboard');
    });
});
