@extends('layouts.admin')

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
        
        /* body {
            background-color: var(--background);
            color: var(--text-dark);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        } */
        
        .admin-containerz {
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
            border: none;
        }
        
        .card-header {
            background: var(--primary-blue);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        /* Table Styling */
        .table-container {
            overflow-x: auto;
        }
        
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        
        .table th {
            background-color: var(--light-blue);
            color: var(--dark-blue);
            font-weight: 600;
            padding: 12px 15px;
            border-bottom: 2px solid var(--primary-blue);
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }
        
        .table tr:hover {
            background-color: rgba(187, 222, 251, 0.2);
        }
        
        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background: #3d8b40;
            color: white;
        }
        
        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--dark-blue);
            color: white;
        }
        
        .btn-danger {
            background: var(--error);
            color: white;
        }
        
        .btn-danger:hover {
            background: #d32f2f;
            color: white;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        
        /* Alert Styling */
        .alert {
            border-radius: 6px;
            border-left: 4px solid;
            padding: 15px;
        }
        
        .alert-success {
            background-color: #E8F5E9;
            color: var(--success);
            border-left-color: var(--success);
        }
        
        /* Badge Styling */
        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .bg-info {
            background-color: var(--primary-blue) !important;
        }
        
        .bg-secondary {
            background-color: #78909C !important;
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
        }
    </style>
</head>
<body>
    <div class="admin-containerz">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-exchange-alt"></i> Gestion des prêts (UAD)</h1>
           
        </div>

      

        <!-- Actions and Filters -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <a href="{{ route('prets.create') }}" class="btn btn-success mb-2">
                <i class="fas fa-plus"></i> Enregistrer un nouveau prêt
            </a>
            
            <div class="filter-section">
                <select class="filter-select">
                    <option>Tous les statuts</option>
                    <option>Actifs</option>
                    <option>Retournés</option>
                    <option>En retard</option>
                </select>
                
                <select class="filter-select">
                    <option>Tous les sites</option>
                    <option>UAD</option>
                    <option>UGB</option>
                </select>
                
                <input type="text" placeholder="Rechercher..." class="filter-select">
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Prêts Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0"><i class="fas fa-list"></i> Liste des prêts</h2>
                <span style="background: white; color: var(--primary-blue); padding: 5px 10px; border-radius: 20px;">
                    {{ count($prets) }} prêt(s)
                </span>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Étudiant</th>
                                <th>Ouvrage</th>
                                <th>Date d'emprunt</th>
                                <th>Date de retour</th>
                                <th>Bibliothèque</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prets as $pret)
                            <tr>
                                <td><strong>{{ $pret->idPret }}</strong></td>
                                <td>{{ $pret->etudiant->nom }}</td>
                                <td>{{ $pret->titre }}</td>
                                <td>{{ \Carbon\Carbon::parse($pret->date_emprunt)->format('d/m/Y') }}</td>
                                <td>
                                    @if ($pret->date_retour)
                                        {{ \Carbon\Carbon::parse($pret->date_retour)->format('d/m/Y') }}
                                    @else
                                        <span class="text-danger"><i class="fas fa-exclamation-circle"></i> Non retourné</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $pret->site === 'UGB' ? 'info' : 'secondary' }}">
                                        {{ $pret->site }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        @if (!$pret->date_retour)
                                            <form action="{{ route('prets.update', $pret->idPret) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Êtes-vous sûr que l\'étudiant a retourné le livre ?')">
                                                    <i class="fas fa-check"></i> Retourner
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-success"><i class="fas fa-check-circle"></i> Retourné</span>
                                        @endif

                                        <form action="{{ route('prets.destroy', $pret->idPret) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce prêt ?')">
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
            const statusFilter = document.querySelector('.filter-section select:first-child');
            const siteFilter = document.querySelector('.filter-section select:nth-child(2)');
            const searchInput = document.querySelector('.filter-section input');
            const tableRows = document.querySelectorAll('tbody tr');
            
            function applyFilters() {
                const statusValue = statusFilter.value;
                const siteValue = siteFilter.value;
                const searchText = searchInput.value.toLowerCase();
                
                tableRows.forEach(row => {
                    const status = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
                    const site = row.querySelector('td:nth-child(6)').textContent.toLowerCase();
                    const student = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const book = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    let statusMatch = true;
                    let siteMatch = true;
                    let searchMatch = true;
                    
                    if (statusValue !== 'Tous les statuts') {
                        if (statusValue === 'Actifs' && status.includes('retourné')) statusMatch = false;
                        if (statusValue === 'Retournés' && !status.includes('retourné')) statusMatch = false;
                        if (statusValue === 'En retard' && !status.includes('non retourné')) statusMatch = false;
                    }
                    
                    if (siteValue !== 'Tous les sites') {
                        if (!site.includes(siteValue.toLowerCase())) siteMatch = false;
                    }
                    
                    if (searchText) {
                        if (!student.includes(searchText) && !book.includes(searchText)) searchMatch = false;
                    }
                    
                    if (statusMatch && siteMatch && searchMatch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            statusFilter.addEventListener('change', applyFilters);
            siteFilter.addEventListener('change', applyFilters);
            searchInput.addEventListener('input', applyFilters);
        });
    </script>

@endsection
