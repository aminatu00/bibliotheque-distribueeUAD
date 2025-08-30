@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')

 <div class="admin-container">
        <!-- Sidebar Navigation -->
       
        <!-- Main Content -->
        <main class="main-contentes">
            <!-- <div class="header">
                <h1><i class="fas fa-user-plus"></i> Ajouter un étudiant</h1>
                <div class="user-info">
                    <img src="https://ui-avatars.com/api/?name=Admin+UAD&background=0D8ABC&color=fff" alt="Admin">
                    <span>Administrateur UAD</span>
                </div>
            </div> -->

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-graduate"></i>
                    Nouvel étudiant
                </div>
                <div class="card-body">
                    <!-- Affichage des erreurs -->
                    @if ($errors->any())
                        <div class="alert-error">
                            @foreach ($errors->all() as $error)
                                <p><i class="fas fa-exclamation-circle"></i> {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('etudiants.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="nom">Nom :</label>
                            <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="adresse">Adresse :</label>
                            <input type="text" id="adresse" name="adresse" class="form-control" value="{{ old('adresse') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="specialite">Spécialité :</label>
                            <input type="text" id="specialite" name="specialite" class="form-control" value="{{ old('specialite') }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="identifiant">Identifiant :</label>
                            <input type="text" id="identifiant" name="identifiant" class="form-control" value="{{ old('identifiant') }}" required>
                        </div>
                        
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i> Le mot de passe sera automatiquement : <strong>uad{{ date('Y') }}</strong>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Script simple pour améliorer l'interaction
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter un effet de focus sur les champs de formulaire
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
            
            // Confirmation avant annulation
            document.querySelector('.btn-secondary').addEventListener('click', function() {
                if (confirm('Voulez-vous vraiment annuler ? Les données saisies seront perdues.')) {
                    window.location.href = "{{ route('etudiants.index') }}";
                }
            });
        });
    </script>
@endsection
