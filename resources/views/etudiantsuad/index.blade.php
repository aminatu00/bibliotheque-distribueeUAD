@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')

 <div class="container">
        <div class="page-header">
            <h1 class="page-title">Gestion des Étudiants UAD</h1>
            <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un étudiant
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($uad->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <p class="empty-text">Aucun étudiant n'est enregistré</p>
                <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter le premier étudiant
                </a>
            </div>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Université</th>
                            <th>Spécialité</th>
                            <th>Emprunts</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($uad as $etud)
                            <tr>
                                <td><span class="badge badge-primary">{{ $etud->identifiant }}</span></td>
                                <td>{{ $etud->nom }}</td>
                                <td>
                                    @if ($etud->universite === 'UAD')
                                        <span class="badge badge-primary">UAD</span>
                                    @else
                                        <span class="badge badge-warning">UGB</span>
                                    @endif
                                </td>
                                <td>{{ $etud->specialite ?? 'Non spécifiée' }}</td>
                                <td>
                                    <span class="badge {{ $etud->nbreEmprunts > 0 ? 'badge-success' : 'badge-primary' }}">
                                        {{ $etud->nbreEmprunts }} emprunt(s)
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        @if ($etud->universite === 'UAD')
                                            <a href="{{ route('etudiants.edit', $etud->idEtud) }}" class="btn btn-warning">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            <form action="{{ route('etudiants.destroy', $etud->idEtud) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge badge-warning">UGB - non modifiable</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div>
            <a href="{{ url()->previous() }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <script>
        // Confirmation de suppression
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');
            
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endsection
