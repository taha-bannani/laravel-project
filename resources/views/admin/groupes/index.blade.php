{{-- resources/views/admin/groupes/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Groupes')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title"><i class="bi bi-people me-2"></i>Gestion des Groupes</h1>
        <p class="page-subtitle">Gérez tous les groupes d'étudiants</p>
    </div>
    <a href="{{ route('admin.groupes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i> Nouveau Groupe
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Groupes ({{ $groupes->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Niveau</th>
                        <th>Nombre d'étudiants</th>
                        <th>Étudiants inscrits</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groupes as $groupe)
                        <tr>
                            <td><span class="badge" style="background: #F3F4F6; color: #6B7280;">#{{ $groupe->id }}</span></td>
                            <td><strong>{{ $groupe->nom }}</strong></td>
                            <td><span class="badge" style="background: #DBEAFE; color: #1E40AF;">{{ $groupe->niveau }}</span></td>
                            <td>{{ $groupe->nombre_etudiant }}</td>
                            <td><span class="badge" style="background: #D1FAE5; color: #065F46;">{{ $groupe->etudiants_count }} inscrits</span></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.groupes.edit', $groupe) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.groupes.destroy', $groupe) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5">Aucun groupe trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

{{-- resources/views/admin/modules/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Modules')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title"><i class="bi bi-book me-2"></i>Gestion des Modules</h1>
        <p class="page-subtitle">Gérez tous les modules d'enseignement</p>
    </div>
    <a href="{{ route('admin.modules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i> Nouveau Module
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Modules ({{ $modules->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du Module</th>
                        <th>Coefficient</th>
                        <th>Professeur</th>
                        <th>Spécialité</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($modules as $module)
                        <tr>
                            <td><span class="badge" style="background: #F3F4F6; color: #6B7280;">#{{ $module->id }}</span></td>
                            <td><strong>{{ $module->nom }}</strong></td>
                            <td><span class="badge" style="background: #DBEAFE; color: #1E40AF;">{{ $module->coefficient }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.8rem; margin-right: 8px;">
                                        {{ substr($module->professeur->nom, 0, 1) }}{{ substr($module->professeur->prenom, 0, 1) }}
                                    </div>
                                    {{ $module->professeur->nom }} {{ $module->professeur->prenom }}
                                </div>
                            </td>
                            <td><span class="badge" style="background: #E0E7FF; color: #3730A3;">{{ $module->professeur->specialite }}</span></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.modules.edit', $module) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.modules.destroy', $module) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5">Aucun module trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

{{-- resources/views/admin/salles/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Salles')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title"><i class="bi bi-door-closed me-2"></i>Gestion des Salles</h1>
        <p class="page-subtitle">Gérez toutes les salles de l'établissement</p>
    </div>
    <a href="{{ route('admin.salles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i> Nouvelle Salle
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Salles ({{ $salles->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Numéro</th>
                        <th>Capacité</th>
                        <th>Étage</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salles as $salle)
                        <tr>
                            <td><span class="badge" style="background: #F3F4F6; color: #6B7280;">#{{ $salle->id }}</span></td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1rem; color: #1F2937;">
                                    <i class="bi bi-door-closed me-2"></i>{{ $salle->numero }}
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.5rem 0.8rem;">
                                    <i class="bi bi-people me-1"></i>{{ $salle->capacite }} places
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 0.5rem 0.8rem;">
                                    Étage {{ $salle->etage }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 0.5rem 0.8rem;">
                                    <i class="bi bi-check-circle me-1"></i>Disponible
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.salles.edit', $salle) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.salles.destroy', $salle) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5">Aucune salle trouvée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection