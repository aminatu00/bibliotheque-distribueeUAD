@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')
  <div class="admin-containere">
        <!-- Header -->
       


        <!-- Search and Filters -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher un ouvrage par titre, auteur ou domaine...">
            </div>
            <select class="filter-select">
                <option>Tous les sites</option>
                <option>Site principal</option>
                <option>Annexe</option>
            </select>
            <select class="filter-select">
                <option>Tous les états</option>
                <option>Disponible</option>
                <option>Emprunté</option>
                <option>Réservé</option>
            </select>
            <a href="{{ route('ouvrages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un ouvrage
            </a>
        </div>

        <!-- Ouvrages Table -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-list"></i> Liste des ouvrages</h2>
                <div>
                    <span style="background: white; color: var(--primary-blue); padding: 5px 10px; border-radius: 20px;">
                        {{ count($ouvrages) }} ouvrage(s)
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Stock</th>
                                <th>Site</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ouvrages as $ouvrage)
                            <tr>
                                <td>{{ $ouvrage->idOuv }}</td>
                                <td><strong>{{ $ouvrage->titre }}</strong></td>
                                <td>{{ $ouvrage->auteur->nom_auteur ?? 'Inconnu' }}</td>
                                <td>
                                    <span class="stock-badge" style="background: {{ $ouvrage->stock > 5 ? '#E8F5E9' : '#FFEBEE' }}; color: {{ $ouvrage->stock > 5 ? '#4CAF50' : '#F44336' }}; padding: 5px 10px; border-radius: 20px;">
                                        {{ $ouvrage->stock }} disponible(s)
                                    </span>
                                </td>
                                <td>{{ $ouvrage->site }}</td>
                                <td>
                                    @if($ouvrage->image)
                                        <img src="{{ asset('storage/' . $ouvrage->image) }}" alt="Couverture du livre" class="book-image">
                                    @else
                                        <img src="https://via.placeholder.com/60x80?text=No+Image" alt="Aucune image" class="book-image">
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('ouvrages.edit', $ouvrage->idOuv) }}" class="btn btn-secondary">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <form action="{{ route('ouvrages.destroy', $ouvrage->idOuv) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet ouvrage ?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-box input');
            const tableRows = document.querySelectorAll('tbody tr');
            
            searchInput.addEventListener('input', function() {
                const searchText = this.value.toLowerCase();
                
                tableRows.forEach(row => {
                    const title = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const author = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    if (title.includes(searchText) || author.includes(searchText)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            // Confirmation before deletion
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet ouvrage ?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>

@endsection
