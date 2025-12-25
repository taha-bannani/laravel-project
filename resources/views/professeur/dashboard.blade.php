{{-- resources/views/professeur/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Professeur')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-person-badge me-2"></i>
        Bienvenue, {{ $professeur->prenom }} {{ $professeur->nom }}
    </h1>
    <p class="page-subtitle">Votre espace personnel - {{ $professeur->specialite }}</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">MES MODULES</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $professeur->modules->count() }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-book" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #10B981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">SÉANCES TOTALES</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $seances->count() }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #10B981; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-calendar-event" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #3B82F6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">CETTE SEMAINE</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">
                            {{ $seances->whereBetween('jour', [now()->startOfWeek(), now()->endOfWeek()])->count() }}
                        </h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #3B82F6; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-calendar-week" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #F59E0B;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">AUJOURD'HUI</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">
                            {{ $seances->where('jour', now()->format('Y-m-d'))->count() }}
                        </h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #F59E0B; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-calendar-day" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-check me-2"></i>
                    Mon Emploi du Temps
                </h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-secondary active">Semaine</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Mois</button>
                </div>
            </div>
            <div class="card-body">
                @php
                    $seancesSemaine = $seances->whereBetween('jour', [now()->startOfWeek(), now()->endOfWeek()])->sortBy('jour')->sortBy('heure_debut');
                @endphp

                @if($seancesSemaine->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($seancesSemaine as $seance)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 0.5rem 0.8rem; margin-right: 12px;">
                                                <i class="bi bi-calendar me-1"></i>
                                                {{ \Carbon\Carbon::parse($seance->jour)->format('d/m/Y') }}
                                            </span>
                                            <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.5rem 0.8rem;">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                            </span>
                                        </div>
                                        <h6 class="mb-2" style="font-weight: 600; color: #1F2937;">
                                            <i class="bi bi-book me-2"></i>
                                            {{ $seance->module->nom }}
                                        </h6>
                                        <div class="d-flex gap-3">
                                            <span class="text-muted" style="font-size: 0.9rem;">
                                                <i class="bi bi-people me-1"></i>
                                                {{ $seance->groupe->nom }}
                                            </span>
                                            <span class="text-muted" style="font-size: 0.9rem;">
                                                <i class="bi bi-door-closed me-1"></i>
                                                Salle {{ $seance->salle->numero }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #D1D5DB;"></i>
                        <p class="text-muted mt-3">Aucune séance programmée cette semaine</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-book me-2"></i>
                    Mes Modules
                </h5>
            </div>
            <div class="card-body">
                @if($professeur->modules->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($professeur->modules as $module)
                            <div class="list-group-item d-flex justify-content-between align-items-center" style="padding: 0.8rem 0;">
                                <div>
                                    <div style="font-weight: 600; color: #1F2937;">{{ $module->nom }}</div>
                                    <small class="text-muted">Coefficient: {{ $module->coefficient }}</small>
                                </div>
                                <span class="badge" style="background: #D1FAE5; color: #065F46;">
                                    {{ $module->seances->count() }} séances
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Aucun module assigné</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-day me-2"></i>
                    Aujourd'hui
                </h5>
            </div>
            <div class="card-body">
                @php
                    $seancesAujourdhui = $seances->where('jour', now()->format('Y-m-d'))->sortBy('heure_debut');
                @endphp

                @if($seancesAujourdhui->count() > 0)
                    <div class="timeline">
                        @foreach($seancesAujourdhui as $seance)
                            <div class="mb-3 pb-3" style="border-bottom: 1px solid #F3F4F6;">
                                <div style="font-weight: 600; color: #667eea; margin-bottom: 4px;">
                                    {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                </div>
                                <div style="font-weight: 600; color: #1F2937;">{{ $seance->module->nom }}</div>
                                <div style="font-size: 0.85rem; color: #6B7280;">
                                    {{ $seance->groupe->nom }} - Salle {{ $seance->salle->numero }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-calendar-x" style="font-size: 2rem; color: #D1D5DB;"></i>
                        <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Pas de cours aujourd'hui</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection