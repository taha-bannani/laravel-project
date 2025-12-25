<?php
// app/Http/Controllers/Admin/ProfesseurController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::all();
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('admin.professeurs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:professeurs,email',
            'password' => 'required|string|min:6',
            'specialite' => 'required|string|max:255',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        Professeur::create($validated);

        return redirect()->route('admin.professeurs.index')
            ->with('success', 'Professeur créé avec succès.');
    }

    public function edit(Professeur $professeur)
    {
        return view('admin.professeurs.edit', compact('professeur'));
    }

    public function update(Request $request)
    {
       $idProfesseur = $request->id;
       $professeur = Professeur::find($idProfesseur);
       $professeur->nom = $request->input('nom');
       $professeur->prenom = $request->input('prenom');
       $professeur->email = $request->input('email');
       if ($request->filled('password')) {
           $professeur->password = Hash::make($request->input('password'));
       }
       $professeur->save();
         return redirect()->route('admin.professeurs.index')
              ->with('success', 'Professeur mis à jour avec succès.');
    }

    public function destroy(Professeur $professeur)
    {
        $professeur = Professeur::find($professeur->id);
        $professeur->delete();
         return redirect('admin/professeurs')
                ->with('success', 'Professeur supprimé avec succès.');
    }
}