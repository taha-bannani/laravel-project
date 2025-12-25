{{-- resources/views/admin/professeurs/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Ajouter un Professeur')

@section('content')
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="text-decoration: none;">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.professeurs.index') }}" style="text-decoration: none;">Professeurs</a></li>
            <li class="breadcrumb-item active">Nouveau</li>
        </ol>
    </nav>
    <h1 class="page-title">
        <i class="bi bi-person-plus me-2"></i>
        Ajouter un Professeur
    </h1>
    <p class="page-subtitle">Remplissez le formulaire pour ajouter un nouveau professeur</p>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informations du Professeur
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.professeurs.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">
                                Nom <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nom') is-invalid @enderror" 
                                   id="nom" 
                                   name="nom" 
                                   value="{{ old('nom') }}" 
                                   placeholder="Ex: Alami"
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">
                                Prénom <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('prenom') is-invalid @enderror" 
                                   id="prenom" 
                                   name="prenom" 
                                   value="{{ old('prenom') }}" 
                                   placeholder="Ex: Hassan"
                                   required>
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-1"></i>
                            Adresse Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="hassan.alami@example.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Cette adresse sera utilisée pour la connexion</small>
                    </div>

                    <div class="mb-3">
                        <label for="specialite" class="form-label">
                            <i class="bi bi-mortarboard me-1"></i>
                            Spécialité <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('specialite') is-invalid @enderror" 
                               id="specialite" 
                               name="specialite" 
                               value="{{ old('specialite') }}" 
                               placeholder="Ex: Informatique, Mathématiques, Physique..."
                               required>
                        @error('specialite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock me-1"></i>
                            Mot de passe <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Minimum 6 caractères"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Le professeur pourra le modifier après la première connexion</small>
                    </div>

                    <div class="alert" style="background: #EFF6FF; border-left: 4px solid #3B82F6; color: #1E40AF;">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Un email de confirmation sera envoyé au professeur avec ses identifiants de connexion.
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.professeurs.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection