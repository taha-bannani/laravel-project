<?php
// app/Http/Controllers/Admin/SalleController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('admin.salles.index', compact('salles'));
    }

    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|unique:salles,numero',
            'capacite' => 'required|integer|min:1',
            'etage' => 'required|integer',
        ]);

        Salle::create($validated);

        return redirect()->route('admin.salles.index')
            ->with('success', 'Salle créée avec succès.');
    }

    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request)
    {
        $idSalle = $request->id;
        $salle = Salle::find($idSalle);
        $salle->numero = $request->input('numero');
        $salle->capacite = $request->input('capacite');
        $salle->etage = $request->input('etage');
        $salle->save();
        return redirect()->route('admin.salles.index')
            ->with('success', 'Salle mise à jour avec succès.');
    }

    public function destroy(Salle $salle)
    {
        $salle = Salle::find($salle->id);
        $salle->delete();
         return redirect('admin/salles')
                ->with('success', 'Salle supprimée avec succès.');
    }
}