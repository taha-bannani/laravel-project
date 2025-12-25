<?php
// app/Http/Controllers/Admin/GroupeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::withCount('etudiants')->get();
        return view('admin.groupes.index', compact('groupes'));
    }

    public function create()
    {
        return view('admin.groupes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'nombre_etudiant' => 'required|integer|min:1',
        ]);

        Groupe::create($validated);

        return redirect()->route('admin.groupes.index')
            ->with('success', 'Groupe créé avec succès.');
    }

    public function edit(Groupe $groupe)
    {
        return view('admin.groupes.edit', compact('groupe'));
    }

    public function update(Request $request, Groupe $groupe)
    {
        $idGroupe = $groupe->id;
        $groupe = Groupe::find($idGroupe);
        $groupe->nom = $request->input('nom');
        $groupe->niveau = $request->input('niveau');
        $groupe->nombre_etudiant = $request->input('nombre_etudiant');
        $groupe->save();
        return redirect()->route('admin.groupes.index')
            ->with('success', 'Groupe mis à jour avec succès.');
    }

    public function destroy(Groupe $groupe)
    {
        $groupe = Groupe::find($groupe->id);
        $groupe->delete();
       return redirect('admin/groupes')
            ->with('success', 'Groupe supprimé avec succès.');
    }
}