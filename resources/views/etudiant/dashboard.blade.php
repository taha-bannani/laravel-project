{{-- resources/views/etudiant/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Étudiant')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-mortarboard me-2"></i>
        Bienvenue, {{ $etudiant->prenom }} {{ $etudiant->nom }}
    </h1>
    <p class="page-subtitle">Votre emploi du temps - {{ $groupe->nom }} ({{ $groupe->niveau }})</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">MON GROUPE</p>
                        <h4 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $groupe->nom }}</h4>
                        <small class="text-muted">{{ $groupe->nombre_etudiant }} étudiants</small>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-people" style="font-size: 1.8rem; color: white;"></i>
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
                    Emploi du Temps de la Semaine
                </h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-secondary active">Vue Liste</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Vue Calendrier</button>
                </div>
            </div>
            <div class="card-body">
                @php
                    $seancesSemaine = $seances->whereBetween('jour', [now()->startOfWeek(), now()->endOfWeek()])
                        ->sortBy('jour')
                        ->sortBy('heure_debut')
                        ->groupBy(function($seance) {
                            return \Carbon\Carbon::parse($seance->jour)->format('l');
                        });
                    
                    $joursFr = [
                        'Monday' => 'Lundi',
                        'Tuesday' => 'Mardi',
                        'Wednesday' => 'Mercredi',
                        'Thursday' => 'Jeudi',
                        'Friday' => 'Vendredi',
                        'Saturday' => 'Samedi',
                        'Sunday' => 'Dimanche'
                    ];
                @endphp

                @if($seancesSemaine->count() > 0)
                    @foreach($seancesSemaine as $jour => $seancesJour)
                        <div class="mb-4">
                            <h6 style="font-weight: 700; color: #667eea; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #E5E7EB;">
                                <i class="bi bi-calendar3 me-2"></i>
                                {{ $joursFr[$jour] ?? $jour }} - {{ \Carbon\Carbon::parse($seancesJour->first()->jour)->format('d/m/Y') }}
                            </h6>
                            
                            @foreach($seancesJour as $seance)
                                <div class="card mb-3" style="border-left: 4px solid #667eea;">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-2">
                                                <div class="text-center">
                                                    <div style="font-weight: 700; font-size: 1.2rem; color: #667eea;">
                                                        {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }}
                                                    </div>
                                                    <div style="font-size: 0.9rem; color: #6B7280;">
                                                        {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <h5 style="font-weight: 700; color: #1F2937; margin-bottom: 0.5rem;">
                                                    <i class="bi bi-book me-2"></i>
                                                    {{ $seance->module->nom }}
                                                </h5>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.4rem 0.8rem;">
                                                        <i class="bi bi-person-badge me-1"></i>
                                                        {{ $seance->professeur->nom }} {{ $seance->professeur->prenom }}
                                                    </span>
                                                    <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 0.4rem 0.8rem;">
                                                        <i class="bi bi-door-closed me-1"></i>
                                                        Salle {{ $seance->salle->numero }} (Étage {{ $seance->salle->etage }})
                                                    </span>
                                                    <span class="badge" style="background: #E0E7FF; color: #3730A3; padding: 0.4rem 0.8rem;">
                                                        <i class="bi bi-mortarboard me-1"></i>
                                                        {{ $seance->professeur->specialite }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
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
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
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
                            <div class="mb-3 pb-3" style="border-left: 3px solid #667eea; padding-left: 1rem; border-bottom: 1px solid #F3F4F6;">
                                <div style="font-weight: 700; color: #667eea; margin-bottom: 4px;">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                </div>
                                <div style="font-weight: 600; color: #1F2937;">{{ $seance->module->nom }}</div>
                                <div style="font-size: 0.85rem; color: #6B7280;">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $seance->professeur->nom }}
                                </div>
                                <div style="font-size: 0.85rem; color: #6B7280;">
                                    <i class="bi bi-door-closed me-1"></i>
                                    Salle {{ $seance->salle->numero }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-emoji-smile" style="font-size: 2rem; color: #D1D5DB;"></i>
                        <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Pas de cours aujourd'hui !</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informations Groupe
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div style="font-weight: 600; color: #6B7280; font-size: 0.85rem; margin-bottom: 4px;">NOM DU GROUPE</div>
                    <div style="font-weight: 700; color: #1F2937; font-size: 1.1rem;">{{ $groupe->nom }}</div>
                </div>
                <div class="mb-3">
                    <div style="font-weight: 600; color: #6B7280; font-size: 0.85rem; margin-bottom: 4px;">NIVEAU</div>
                    <div style="font-weight: 700; color: #1F2937; font-size: 1.1rem;">{{ $groupe->niveau }}</div>
                </div>
                <div class="mb-0">
                    <div style="font-weight: 600; color: #6B7280; font-size: 0.85rem; margin-bottom: 4px;">EFFECTIF</div>
                    <div style="font-weight: 700; color: #1F2937; font-size: 1.1rem;">
                        <i class="bi bi-people me-2"></i>
                        {{ $groupe->nombre_etudiant }} étudiants
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection