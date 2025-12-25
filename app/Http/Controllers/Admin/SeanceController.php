<?php
// app/Http/Controllers/Admin/SeanceController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seance;
use App\Models\Module;
use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SeanceController extends Controller
{
    public function index()
    {
        $seances = Seance::with(['module', 'professeur', 'groupe', 'salle'])
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();
        
        return view('admin.seances.index', compact('seances'));
    }

    public function create()
    {
        $modules = Module::all();
        $professeurs = Professeur::all();
        $groupes = Groupe::all();
        $salles = Salle::all();

        return view('admin.seances.create', compact('modules', 'professeurs', 'groupes', 'salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jour' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'id_module' => 'required|exists:modules,id',
            'id_professeur' => 'required|exists:professeurs,id',
            'id_groupe' => 'required|exists:groupes,id',
            'id_salle' => 'required|exists:salles,id',
        ]);

        // Vérification des conflits
        $this->checkConflicts($validated);

        Seance::create($validated);

        return redirect()->route('admin.seances.index')
            ->with('success', 'Séance créée avec succès.');
    }

    public function edit(Seance $seance)
    {
        $modules = Module::all();
        $professeurs = Professeur::all();
        $groupes = Groupe::all();
        $salles = Salle::all();

        return view('admin.seances.edit', compact('seance', 'modules', 'professeurs', 'groupes', 'salles'));
    }

    public function update(Request $request)
    {
        $idSeance = $request->id;
        $seance = Seance::find($idSeance);
        $seance->jour = $request->input('jour');
        $seance->heure_debut = $request->input('heure_debut');
        $seance->heure_fin = $request->input('heure_fin');
        $seance->id_module = $request->input('id_module');
        $seance->id_professeur = $request->input('id_professeur');
        $seance->id_groupe = $request->input('id_groupe');
        $seance->id_salle = $request->input('id_salle');
        $seance->save();
        return redirect()->route('admin.seances.index')
            ->with('success', 'Séance mise à jour avec succès.');
    }

public function destroy(Seance $seance)
{
    $seance = Seance::find($seance->id);
    $seance->delete();
    return redirect('admin/seances')
        ->with('success', 'Séance supprimée avec succès.');
}


private function checkConflicts(array $data, $excludeId = null)
{
    $query = Seance::where('jour', $data['jour'])
        ->where(function ($q) use ($data) {
            $q->whereBetween('heure_debut', [$data['heure_debut'], $data['heure_fin']])
              ->orWhereBetween('heure_fin', [$data['heure_debut'], $data['heure_fin']])
              ->orWhere(function ($q2) use ($data) {
                  $q2->where('heure_debut', '<=', $data['heure_debut'])
                     ->where('heure_fin', '>=', $data['heure_fin']);
              });
        });

    if ($excludeId) {
        $query->where('id', '!=', $excludeId);
    }

    // Conflit de salle
    $conflitSalle = (clone $query)->where('id_salle', $data['id_salle'])->exists();
    if ($conflitSalle) {
        throw ValidationException::withMessages([
            'id_salle' => 'Cette salle est déjà réservée pour ce créneau horaire.',
        ]);
    }

    // Conflit de professeur
    $conflitProfesseur = (clone $query)->where('id_professeur', $data['id_professeur'])->exists();
    if ($conflitProfesseur) {
        throw ValidationException::withMessages([
            'id_professeur' => 'Ce professeur a déjà une séance à ce créneau horaire.',
        ]);
    }

    // Conflit de groupe
    $conflitGroupe = (clone $query)->where('id_groupe', $data['id_groupe'])->exists();
    if ($conflitGroupe) {
        throw ValidationException::withMessages([
            'id_groupe' => 'Ce groupe a déjà une séance à ce créneau horaire.',
        ]);
    }
}

/**
 * Affiche l'emploi du temps global
 */
public function calendar(Request $request)
{
    $week = $request->query('week', now()->weekOfYear);
    $year = $request->query('year', now()->year);

    $startDate = now()->setISODate($year, $week)->startOfWeek();
    $endDate = $startDate->copy()->endOfWeek();

    $seances = Seance::with(['module', 'professeur', 'groupe', 'salle'])
        ->whereBetween('jour', [$startDate, $endDate])
        ->orderBy('jour')
        ->orderBy('heure_debut')
        ->get();

    return view('admin.seances.calendar', compact('seances', 'startDate', 'endDate', 'week', 'year'));
}
}