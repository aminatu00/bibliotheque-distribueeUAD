@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('header', 'Dashboard Administrateur UAD')

@section('content')
    <style>
        :root {
            --primary-blue: #1976D2;
            --dark-blue: #0D47A1;
            --light-blue: #BBDEFB;
            --background: #F5F9FF;
            --card-bg: #FFFFFF;
            --text-dark: #333333;
            --text-light: #666666;
            --border-color: #E0E0E0;
            --success: #4CAF50;
            --error: #F44336;
            --warning: #FF9800;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* body {
            background-color: var(--background);
            color: var(--text-dark);
            line-height: 1.6;
        }
         */
        .admin-containerm {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .header h1 {
            color: var(--primary-blue);
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        /* Card Styling */
        .card {
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header {
            background: var(--primary-blue);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Table Styling */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            background-color: var(--light-blue);
            color: var(--dark-blue);
            font-weight: 600;
        }
        
        tr:hover {
            background-color: rgba(187, 222, 251, 0.2);
        }
        
        /* Button Styling */
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--dark-blue);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: var(--text-dark);
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .btn-danger {
            background: var(--error);
            color: white;
        }
        
        .btn-danger:hover {
            background: #d32f2f;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        
        /* Alert Styling */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #E8F5E9;
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        
        /* Badge Styling */
        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        .badge-success {
            background-color: #E8F5E9;
            color: var(--success);
        }
        
        .badge-warning {
            background-color: #FFF8E1;
            color: var(--warning);
        }
        
        .badge-info {
            background-color: #E3F2FD;
            color: var(--primary-blue);
        }
        
        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        /* Stats cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-blue);
            margin: 10px 0;
        }
        
        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        /* Filter section */
        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-select {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: white;
            min-width: 150px;
        }
        
        .search-box {
            flex: 1;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .filter-section {
                flex-direction: column;
            }
            
            th, td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-containerm">
       

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Total des employés</div>
                <div class="stat-value">{{ count($employes) }}</div>
                <div class="stat-change"><i class="fas fa-users"></i> Tous sites confondus</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Employés UAD</div>
                <div class="stat-value">{{ $employes->where('bibliotheque', 'UAD')->count() }}</div>
                <div class="stat-change"><i class="fas fa-building"></i> Site principal</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Employés UGB</div>
                <div class="stat-value">{{ $employes->where('bibliotheque', 'UGB')->count() }}</div>
                <div class="stat-change"><i class="fas fa-building"></i> Site secondaire</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Nouveaux ce mois</div>
                <div class="stat-value">2</div>
                <div class="stat-change"><i class="fas fa-chart-line"></i> +10% vs mois dernier</div>
            </div>
        </div>

        <!-- Actions and Filters -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <a href="{{ route('employes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un employé
            </a>
            
            <div class="filter-section">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Rechercher un employé...">
                </div>
                
                <select class="filter-select">
                    <option>Tous les statuts</option>
                    <option>Bibliothécaire</option>
                    <option>Assistant</option>
                    <option>Administratif</option>
                </select>
                
                <select class="filter-select">
                    <option>Tous les sites</option>
                    <option>UAD</option>
                    <option>UGB</option>
                </select>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Employés Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0"><i class="fas fa-list"></i> Liste des employés</h2>
                <span style="background: white; color: var(--primary-blue); padding: 5px 10px; border-radius: 20px;">
                    {{ count($employes) }} employé(s)
                </span>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Adresse</th>
                                <th>Statut</th>
                                <th>Bibliothèque</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employes as $employe)
                            <tr>
                                <td><strong>{{ $employe->idEmp }}</strong></td>
                                <td>{{ $employe->nom }}</td>
                                <td>{{ $employe->adresse }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $employe->statut === 'Bibliothécaire' ? 'badge-info' : '' }}
                                        {{ $employe->statut === 'Assistant' ? 'badge-warning' : '' }}
                                        {{ $employe->statut === 'Administratif' ? 'badge-success' : '' }}
                                    ">
                                        {{ $employe->statut }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge 
                                        {{ $employe->bibliotheque === 'UAD' ? 'badge-info' : 'badge-warning' }}
                                    ">
                                        {{ $employe->bibliotheque }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('employes.edit', $employe->idEmp) }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <form action="{{ route('employes.destroy', $employe->idEmp) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet employé ?')">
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
        // Simple filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-box input');
            const statusFilter = document.querySelector('.filter-select:first-of-type');
            const siteFilter = document.querySelector('.filter-select:last-of-type');
            const tableRows = document.querySelectorAll('tbody tr');
            
            function applyFilters() {
                const searchText = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const siteValue = siteFilter.value;
                
                tableRows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const status = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    const site = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                    
                    let searchMatch = true;
                    let statusMatch = true;
                    let siteMatch = true;
                    
                    if (searchText && !name.includes(searchText)) {
                        searchMatch = false;
                    }
                    
                    if (statusValue !== 'Tous les statuts' && !status.includes(statusValue.toLowerCase())) {
                        statusMatch = false;
                    }
                    
                    if (siteValue !== 'Tous les sites' && !site.includes(siteValue.toLowerCase())) {
                        siteMatch = false;
                    }
                    
                    if (searchMatch && statusMatch && siteMatch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            searchInput.addEventListener('input', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
            siteFilter.addEventListener('change', applyFilters);
            
            // Confirmation before deletion
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endsection