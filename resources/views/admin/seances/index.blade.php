{{-- resources/views/admin/seances/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Gestion des Séances')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">
            <i class="bi bi-calendar-event me-2"></i>
            Gestion des Séances
        </h1>
        <p class="page-subtitle">Planifiez et gérez toutes les séances de cours</p>
    </div>
    <div>
        <a href="{{ route('admin.calendar') }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-calendar3 me-2"></i> Vue Calendrier
        </a>
        <a href="{{ route('admin.seances.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Nouvelle Séance
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.seances.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Professeur</label>
                    <select class="form-select" name="professeur">
                        <option value="">Tous</option>
                        <!-- Options dynamiques -->
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Groupe</label>
                    <select class="form-select" name="groupe">
                        <option value="">Tous</option>
                        <!-- Options dynamiques -->
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i> Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Seances List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Liste des Séances ({{ $seances->count() }})</h5>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-sm btn-outline-secondary active">
                <i class="bi bi-list"></i> Liste
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-calendar"></i> Calendrier
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Date & Heure</th>
                        <th>Module</th>
                        <th>Professeur</th>
                        <th>Groupe</th>
                        <th>Salle</th>
                        <th style="width: 150px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seances as $seance)
                        <tr>
                            <td>
                                <span class="badge" style="background: #F3F4F6; color: #6B7280; font-weight: 600;">#{{ $seance->id }}</span>
                            </td>
                            <td>
                                <div>
                                    <div style="font-weight: 600; color: #1F2937;">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($seance->jour)->format('d/m/Y') }}
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.5rem 0.8rem;">
                                    <i class="bi bi-book me-1"></i>
                                    {{ $seance->module->nom }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.8rem; margin-right: 8px;">
                                        {{ substr($seance->professeur->nom, 0, 1) }}{{ substr($seance->professeur->prenom, 0, 1) }}
                                    </div>
                                    <span style="color: #374151;">{{ $seance->professeur->nom }} {{ $seance->professeur->prenom }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 0.5rem 0.8rem;">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $seance->groupe->nom }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 0.5rem 0.8rem;">
                                    <i class="bi bi-door-closed me-1"></i>
                                    Salle {{ $seance->salle->numero }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.seances.edit', $seance) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.seances.destroy', $seance) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette séance ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-calendar-x" style="font-size: 3rem; color: #D1D5DB;"></i>
                                <p class="text-muted mt-3 mb-0">Aucune séance programmée</p>
                                <a href="{{ route('admin.seances.create') }}" class="btn btn-primary btn-sm mt-3">
                                    <i class="bi bi-plus-circle me-1"></i> Planifier une séance
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Legend -->
<div class="card mt-3">
    <div class="card-body">
        <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Légende</h6>
        <div class="row g-3">
            <div class="col-auto">
                <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.5rem 0.8rem;">Module</span>
            </div>
            <div class="col-auto">
                <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 0.5rem 0.8rem;">Groupe</span>
            </div>
            <div class="col-auto">
                <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 0.5rem 0.8rem;">Salle</span>
            </div>
        </div>
    </div>
</div>
@endsection