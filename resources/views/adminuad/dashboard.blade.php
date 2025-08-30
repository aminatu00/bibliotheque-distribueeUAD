@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')

<div class="dashboard-header">
    <h1 class="dashboard-title">Tableau de Bord</h1>
    <p class="dashboard-subtitle">Gérez l'ensemble des ressources de la bibliothèque universitaire</p>
</div>

{{-- Statistiques --}}
<!-- <div class="stats-container">
    <div class="stat-card">
        <div class="stat-number">256</div>
        <div class="stat-label">Étudiants inscrits</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">1,245</div>
        <div class="stat-label">Ouvrages disponibles</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">89</div>
        <div class="stat-label">Emprunts en cours</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">12</div>
        <div class="stat-label">Retards</div>
    </div>
</div> -->

{{-- Cartes --}}
<div class="dashboard-cards">
    {{-- Étudiants --}}
    <div class="card">
        <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
        <h2 class="card-title">Gestion des Étudiants</h2>
        <p class="card-description">Consultez et gérez les étudiants inscrits à l'UAD.</p>
        <a href="{{ route('etudiants.index') }}" class="btn btn-primary">
            <i class="fas fa-list"></i> Voir les étudiants
        </a>
    </div>

    {{-- Ajouter les autres cartes comme tu les as déjà faits... --}}
</div>

@endsection
