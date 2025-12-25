{{-- resources/views/admin/seances/calendar.blade.php --}}
@extends('layouts.app')

@section('title', 'Calendrier des Séances')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">
            <i class="bi bi-calendar3 me-2"></i>
            Calendrier des Séances
        </h1>
        <p class="page-subtitle">Vue hebdomadaire de toutes les séances programmées</p>
    </div>
    <div>
        <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-list me-2"></i> Vue Liste
        </a>
        <a href="{{ route('admin.seances.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Nouvelle Séance
        </a>
    </div>
</div>

<!-- Week Navigator -->
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.calendar', ['week' => $week - 1, 'year' => $year]) }}" class="btn btn-outline-primary">
                <i class="bi bi-chevron-left"></i> Semaine Précédente
            </a>
            
            <div class="text-center">
                <h4 class="mb-1" style="font-weight: 700;">Semaine {{ $week }} - {{ $year }}</h4>
                <p class="text-muted mb-0">
                    Du {{ $startDate->format('d/m/Y') }} au {{ $endDate->format('d/m/Y') }}
                </p>
            </div>
            
            <a href="{{ route('admin.calendar', ['week' => $week + 1, 'year' => $year]) }}" class="btn btn-outline-primary">
                Semaine Suivante <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Calendar Grid -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0" style="table-layout: fixed;">
                <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <tr>
                        <th style="width: 100px; text-align: center;">Heure</th>
                        @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $index => $jour)
                            <th class="text-center">
                                <div>{{ $jour }}</div>
                                <small style="opacity: 0.9;">{{ $startDate->copy()->addDays($index)->format('d/m') }}</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $heures = ['08:00', '09:30', '11:00', '12:30', '14:00', '15:30', '17:00'];
                        $joursSemaine = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    @endphp

                    @foreach($heures as $heure)
                        <tr>
                            <td class="text-center align-middle" style="background: #F9FAFB; font-weight: 600; color: #6B7280;">
                                {{ $heure }}
                            </td>
                            
                            @foreach($joursSemaine as $index => $jourEn)
                                <td style="height: 100px; vertical-align: top; padding: 8px; position: relative;">
                                    @php
                                        $dateJour = $startDate->copy()->addDays($index);
                                        $seancesDuCreneau = $seances->filter(function($seance) use ($dateJour, $heure) {
                                            $seanceDate = \Carbon\Carbon::parse($seance->jour);
                                            $heureDebut = \Carbon\Carbon::parse($seance->heure_debut)->format('H:i');
                                            return $seanceDate->isSameDay($dateJour) && $heureDebut === $heure;
                                        });
                                    @endphp

                                    @foreach($seancesDuCreneau as $seance)
                                        <div class="seance-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 8px; border-radius: 8px; margin-bottom: 4px; font-size: 0.8rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                            <div style="font-weight: 600; margin-bottom: 4px;">
                                                <i class="bi bi-book me-1"></i>
                                                {{ Str::limit($seance->module->nom, 20) }}
                                            </div>
                                            <div style="font-size: 0.75rem; opacity: 0.9;">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($seance->heure_debut)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($seance->heure_fin)->format('H:i') }}
                                            </div>
                                            <div style="font-size: 0.75rem; opacity: 0.9;">
                                                <i class="bi bi-person me-1"></i>
                                                {{ $seance->professeur->nom }}
                                            </div>
                                            <div style="font-size: 0.75rem; opacity: 0.9;">
                                                <i class="bi bi-people me-1"></i>
                                                {{ $seance->groupe->nom }}
                                            </div>
                                            <div style="font-size: 0.75rem; opacity: 0.9;">
                                                <i class="bi bi-door-closed me-1"></i>
                                                Salle {{ $seance->salle->numero }}
                                            </div>
                                            <div class="mt-2">
                                                <a href="{{ route('admin.seances.edit', $seance) }}" class="btn btn-sm" style="background: rgba(255,255,255,0.2); color: white; padding: 2px 8px; font-size: 0.7rem;">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Legend -->
<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <span><i class="bi bi-circle-fill me-2" style="color: #667eea;"></i> Cours Programmé</span>
            <span><i class="bi bi-square me-2"></i> Créneau Disponible</span>
        </div>
    </div>
</div>

@push('styles')
<style>
    .seance-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
        transition: all 0.3s;
    }

    .table-bordered td {
        border: 1px solid #E5E7EB;
    }

    .table-bordered thead th {
        border: none;
    }
</style>
@endpush
@endsection