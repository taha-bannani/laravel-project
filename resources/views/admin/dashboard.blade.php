{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard Administrateur
    </h1>
    <p class="page-subtitle">Vue d'ensemble de la gestion des emplois du temps</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">PROFESSEURS</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $stats['professeurs'] }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-person-badge" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.professeurs.index') }}" class="text-decoration-none" style="color: #667eea; font-size: 0.85rem; font-weight: 600;">
                        Voir tous <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #10B981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">GROUPES</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $stats['groupes'] }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #10B981; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-people" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.groupes.index') }}" class="text-decoration-none" style="color: #10B981; font-size: 0.85rem; font-weight: 600;">
                        Voir tous <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #3B82F6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">MODULES</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $stats['modules'] }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #3B82F6; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-book" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.modules.index') }}" class="text-decoration-none" style="color: #3B82F6; font-size: 0.85rem; font-weight: 600;">
                        Voir tous <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid #F59E0B;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 600;">SALLES</p>
                        <h2 class="mb-0" style="font-weight: 700; color: #1F2937;">{{ $stats['salles'] }}</h2>
                    </div>
                    <div style="width: 60px; height: 60px; background: #F59E0B; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-door-closed" style="font-size: 1.8rem; color: white;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.salles.index') }}" class="text-decoration-none" style="color: #F59E0B; font-size: 0.85rem; font-weight: 600;">
                        Voir toutes <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Seances -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    Séances Programmées
                </h5>
                <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 0.5rem 1rem;">
                    {{ $stats['seances'] }} Séances
                </span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="text-muted mb-0">Gérez toutes les séances de l'établissement</p>
                    <div>
                        <a href="{{ route('admin.seances.create') }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-plus-circle me-1"></i> Nouvelle Séance
                        </a>
                        <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-list me-1"></i> Toutes les séances
                        </a>
                    </div>
                </div>

                <div style="height: 300px; display: flex; align-items: center; justify-content: center; background: #F9FAFB; border-radius: 12px;">
                    <div class="text-center">
                        <i class="bi bi-calendar-check" style="font-size: 4rem; color: #D1D5DB;"></i>
                        <p class="text-muted mt-3">Visualisation des séances</p>
                        <a href="{{ route('admin.calendar') }}" class="btn btn-primary">
                            <i class="bi bi-calendar3 me-1"></i> Voir le calendrier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Actions Rapides
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.professeurs.create') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-person-plus me-2"></i> Ajouter un professeur
                    </a>
                    <a href="{{ route('admin.groupes.create') }}" class="btn btn-outline-success text-start">
                        <i class="bi bi-people me-2"></i> Créer un groupe
                    </a>
                    <a href="{{ route('admin.modules.create') }}" class="btn btn-outline-info text-start">
                        <i class="bi bi-book me-2"></i> Ajouter un module
                    </a>
                    <a href="{{ route('admin.salles.create') }}" class="btn btn-outline-warning text-start">
                        <i class="bi bi-door-open me-2"></i> Ajouter une salle
                    </a>
                    <a href="{{ route('admin.seances.create') }}" class="btn btn-primary text-start">
                        <i class="bi bi-calendar-plus me-2"></i> Planifier une séance
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Statistiques
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size: 0.9rem; color: #6B7280;">Taux d'occupation</span>
                        <span style="font-weight: 600; color: #1F2937;">75%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 50px;">
                        <div class="progress-bar" role="progressbar" style="width: 75%; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size: 0.9rem; color: #6B7280;">Salles disponibles</span>
                        <span style="font-weight: 600; color: #1F2937;">{{ $stats['salles'] }}</span>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size: 0.9rem; color: #6B7280;">Séances cette semaine</span>
                        <span style="font-weight: 600; color: #1F2937;">{{ $stats['seances'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection