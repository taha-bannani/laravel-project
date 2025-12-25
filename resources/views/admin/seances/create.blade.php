{{-- resources/views/admin/seances/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Planifier une Séance')

@section('content')
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="text-decoration: none;">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.seances.index') }}" style="text-decoration: none;">Séances</a></li>
            <li class="breadcrumb-item active">Nouvelle</li>
        </ol>
    </nav>
    <h1 class="page-title">
        <i class="bi bi-calendar-plus me-2"></i>
        Planifier une Nouvelle Séance
    </h1>
    <p class="page-subtitle">Remplissez le formulaire pour planifier une nouvelle séance de cours</p>
</div>

<div class="row">
    <div class="col-lg-9 mx-auto">
        <form action="{{ route('admin.seances.store') }}" method="POST" id="seanceForm">
            @csrf

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>
                        Date et Horaires
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="jour" class="form-label">
                                <i class="bi bi-calendar me-1"></i>
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('jour') is-invalid @enderror" 
                                   id="jour" 
                                   name="jour" 
                                   value="{{ old('jour') }}" 
                                   min="{{ date('Y-m-d') }}"
                                   required>
                            @error('jour')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="heure_debut" class="form-label">
                                <i class="bi bi-clock me-1"></i>
                                Heure de début <span class="text-danger">*</span>
                            </label>
                            <input type="time" 
                                   class="form-control @error('heure_debut') is-invalid @enderror" 
                                   id="heure_debut" 
                                   name="heure_debut" 
                                   value="{{ old('heure_debut') }}" 
                                   required>
                            @error('heure_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="heure_fin" class="form-label">
                                <i class="bi bi-clock-fill me-1"></i>
                                Heure de fin <span class="text-danger">*</span>
                            </label>
                            <input type="time" 
                                   class="form-control @error('heure_fin') is-invalid @enderror" 
                                   id="heure_fin" 
                                   name="heure_fin" 
                                   value="{{ old('heure_fin') }}" 
                                   required>
                            @error('heure_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert" style="background: #EFF6FF; border-left: 4px solid #3B82F6; color: #1E40AF;">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Astuce:</strong> Sélectionnez d'abord la date et les horaires pour vérifier les disponibilités.
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-book me-2"></i>
                        Module et Enseignant
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_module" class="form-label">
                                Module <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('id_module') is-invalid @enderror" 
                                    id="id_module" 
                                    name="id_module" 
                                    required>
                                <option value="">Sélectionnez un module</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}" {{ old('id_module') == $module->id ? 'selected' : '' }}>
                                        {{ $module->nom }} (Coef: {{ $module->coefficient }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_module')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_professeur" class="form-label">
                                Professeur <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('id_professeur') is-invalid @enderror" 
                                    id="id_professeur" 
                                    name="id_professeur" 
                                    required>
                                <option value="">Sélectionnez un professeur</option>
                                @foreach($professeurs as $professeur)
                                    <option value="{{ $professeur->id }}" {{ old('id_professeur') == $professeur->id ? 'selected' : '' }}>
                                        {{ $professeur->nom }} {{ $professeur->prenom }} ({{ $professeur->specialite }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_professeur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people me-2"></i>
                        Groupe et Salle
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_groupe" class="form-label">
                                Groupe <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('id_groupe') is-invalid @enderror" 
                                    id="id_groupe" 
                                    name="id_groupe" 
                                    required>
                                <option value="">Sélectionnez un groupe</option>
                                @foreach($groupes as $groupe)
                                    <option value="{{ $groupe->id }}" {{ old('id_groupe') == $groupe->id ? 'selected' : '' }}>
                                        {{ $groupe->nom }} ({{ $groupe->niveau }}) - {{ $groupe->nombre_etudiant }} étudiants
                                    </option>
                                @endforeach
                            </select>
                            @error('id_groupe')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_salle" class="form-label">
                                Salle <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('id_salle') is-invalid @enderror" 
                                    id="id_salle" 
                                    name="id_salle" 
                                    required>
                                <option value="">Sélectionnez une salle</option>
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}" {{ old('id_salle') == $salle->id ? 'selected' : '' }}>
                                        Salle {{ $salle->numero }} (Capacité: {{ $salle->capacite }}, Étage: {{ $salle->etage }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_salle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Warning Box for Conflicts -->
            <div class="alert alert-warning" style="border-left: 4px solid #F59E0B;">
                <h6 class="alert-heading">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Détection Automatique des Conflits
                </h6>
                <p class="mb-0">Le système vérifiera automatiquement les conflits suivants :</p>
                <ul class="mb-0 mt-2">
                    <li>Disponibilité de la salle au créneau horaire choisi</li>
                    <li>Disponibilité du professeur (pas de cours simultané)</li>
                    <li>Disponibilité du groupe (pas de cours simultané)</li>
                </ul>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.seances.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i> Planifier la Séance
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto-calculate end time (1.5 hours later)
    document.getElementById('heure_debut').addEventListener('change', function() {
        const debut = this.value;
        if (debut) {
            const [hours, minutes] = debut.split(':');
            const startTime = new Date();
            startTime.setHours(parseInt(hours), parseInt(minutes));
            startTime.setHours(startTime.getHours() + 1);
            startTime.setMinutes(startTime.getMinutes() + 30);
            
            const endHours = String(startTime.getHours()).padStart(2, '0');
            const endMinutes = String(startTime.getMinutes()).padStart(2, '0');
            document.getElementById('heure_fin').value = `${endHours}:${endMinutes}`;
        }
    });
</script>
@endpush
@endsection