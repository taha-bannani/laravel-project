{{-- resources/views/admin/professeurs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Gestion des Professeurs')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">
            <i class="bi bi-person-badge me-2"></i>
            Gestion des Professeurs
        </h1>
        <p class="page-subtitle">Gérez tous les professeurs de l'établissement</p>
    </div>
    <a href="{{ route('admin.professeurs.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i> Nouveau Professeur
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Liste des Professeurs ({{ $professeurs->count() }})</h5>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text" style="border-radius: 10px 0 0 10px; background: #F9FAFB; border: 1px solid #E5E7EB;">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="Rechercher..." style="border-radius: 0 10px 10px 0; border-left: none;">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Nom Complet</th>
                        <th>Email</th>
                        <th>Spécialité</th>
                        <th>Modules</th>
                        <th style="width: 150px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($professeurs as $professeur)
                        <tr>
                            <td>
                                <span class="badge" style="background: #F3F4F6; color: #6B7280; font-weight: 600;">#{{ $professeur->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                        {{ substr($professeur->nom, 0, 1) }}{{ substr($professeur->prenom, 0, 1) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #1F2937;">{{ $professeur->nom }} {{ $professeur->prenom }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="bi bi-envelope me-2 text-muted"></i>
                                <span style="color: #6B7280;">{{ $professeur->email }}</span>
                            </td>
                            <td>
                                <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 0.4rem 0.8rem;">
                                    {{ $professeur->specialite }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 0.4rem 0.8rem;">
                                    <i class="bi bi-book me-1"></i>
                                    {{ $professeur->modules->count() }} module(s)
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.professeurs.edit', $professeur) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.professeurs.destroy', $professeur) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?');">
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
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #D1D5DB;"></i>
                                <p class="text-muted mt-3 mb-0">Aucun professeur trouvé</p>
                                <a href="{{ route('admin.professeurs.create') }}" class="btn btn-primary btn-sm mt-3">
                                    <i class="bi bi-plus-circle me-1"></i> Ajouter un professeur
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection