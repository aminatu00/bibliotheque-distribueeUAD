@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')
  <!-- Main Content -->
        <main class="main-contente">
            <!-- <div class="header">
                <h1>Modifier un étudiant</h1>
                <div class="user-info">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="Admin">
                    <span>Administrateur</span>
                </div>
            </div> -->

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-edit"></i>
                    Informations de l'étudiant
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('etudiants.update', $etudiant->idEtud) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="nom">Nom :</label>
                            <input type="text" id="nom" name="nom" class="form-control" value="{{ $etudiant->nom }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="adresse">Adresse :</label>
                            <input type="text" id="adresse" name="adresse" class="form-control" value="{{ $etudiant->adresse }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="universite">Université :</label>
                            <input type="text" id="universite" name="universite" class="form-control" value="{{ $etudiant->universite }}" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="specialite">Spécialité :</label>
                            <input type="text" id="specialite" name="specialite" class="form-control" value="{{ $etudiant->specialite }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="nbreEmprunts">Nombre d'emprunts :</label>
                            <input type="number" id="nbreEmprunts" name="nbreEmprunts" class="form-control" value="{{ $etudiant->nbreEmprunts }}">
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>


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
                if (confirm('Voulez-vous vraiment annuler les modifications ?')) {
                    window.location.href = "{{ route('etudiants.index') }}";
                }
            });
        });
    </script>
@endsection
