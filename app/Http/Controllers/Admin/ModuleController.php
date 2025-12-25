<?php
// app/Http/Controllers/Admin/ModuleController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Professeur;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('professeur')->get();
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        $professeurs = Professeur::all();
        return view('admin.modules.create', compact('professeurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'coefficient' => 'required|numeric|min:0|max:10',
            'id_professeur' => 'required|exists:professeurs,id',
        ]);

        Module::create($validated);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module créé avec succès.');
    }

    public function edit(Module $module)
    {
        $professeurs = Professeur::all();
        return view('admin.modules.edit', compact('module', 'professeurs'));
    }

    public function update(Request $request)
    {
        $idModule = $request->id;
        $module = Module::find($idModule);
        $module->nom = $request->input('nom');
        $module->coefficient = $request->input('coefficient');
        $module->id_professeur = $request->input('id_professeur');
        $module->save();
        return redirect()->route('admin.modules.index')
            ->with('success', 'Module mis à jour avec succès.');
    }

    public function destroy(Module $module)
    {
        $module = Module::find($module->id);
        $module->delete();
       return redirect('admin/modules')
            ->with('success', 'Module supprimé avec succès.');
}
}
