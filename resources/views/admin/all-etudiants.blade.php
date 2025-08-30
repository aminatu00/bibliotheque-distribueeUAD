@extends('layouts.admin')

@section('title', 'Tous les Étudiants')

@section('content')

<head>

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
        
        body {
            background-color: var(--background);
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .admin-containerva {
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
        
        /* Badge Styling */
        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        .badge-primary {
            background-color: #E3F2FD;
            color: var(--primary-blue);
        }
        
        .badge-secondary {
            background-color: #F5F5F5;
            color: var(--text-light);
        }
        
        .badge-success {
            background-color: #E8F5E9;
            color: var(--success);
        }
        
        .badge-warning {
            background-color: #FFF8E1;
            color: var(--warning);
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
    <div class="admin-containerva">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> Tous les étudiants (UAD + UGB)</h1>
          
        </div>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Total des étudiants</div>
                <div class="stat-value">{{ count($etudiants) }}</div>
                <div class="stat-change"><i class="fas fa-users"></i> Tous sites confondus</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Étudiants UAD</div>
                <div class="stat-value">{{ $etudiants->where('universite', 'UAD')->count() }}</div>
                <div class="stat-change"><i class="fas fa-building"></i> Site principal</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Étudiants UGB</div>
                <div class="stat-value">{{ $etudiants->where('universite', 'UGB')->count() }}</div>
                <div class="stat-change"><i class="fas fa-building"></i> Site secondaire</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Moyenne d'emprunts</div>
                <div class="stat-value">{{ number_format($etudiants->avg('nbreEmprunts'), 1) }}</div>
                <div class="stat-change"><i class="fas fa-book"></i> Par étudiant</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher un étudiant...">
            </div>
            
            <select class="filter-select">
                <option>Toutes les universités</option>
                <option>UAD</option>
                <option>UGB</option>
            </select>
            
            <select class="filter-select">
                <option>Toutes les spécialités</option>
                <option>Informatique</option>
                <option>Mathématiques</option>
                <option>Physique</option>
                <option>Chimie</option>
                <option>Biologie</option>
            </select>
            
            <select class="filter-select">
                <option>Tous les emprunts</option>
                <option>0 emprunt</option>
                <option>1-3 emprunts</option>
                <option>4+ emprunts</option>
            </select>
        </div>

        <!-- Students Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0"><i class="fas fa-list"></i> Liste des étudiants</h2>
                <span style="background: white; color: var(--primary-blue); padding: 5px 10px; border-radius: 20px;">
                    {{ count($etudiants) }} étudiant(s)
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
        <th>Université</th>
        <th>Spécialité</th>
        <th>Nombre d'emprunts</th>
    </tr>
</thead>

                        <tbody>
                            @foreach ($etudiants as $etudiant)
                              <tr>
    <td>{{ $etudiant->identifiant ?? '—' }}</td>
    <td><strong>{{ $etudiant->nom }}</strong></td>

                                    <td>{{ $etudiant->adresse ?? '—' }}</td>
                                    <td>
                                        <span class="badge {{ $etudiant->universite === 'UAD' ? 'badge-primary' : 'badge-secondary' }}">
                                            {{ $etudiant->universite }}
                                        </span>
                                    </td>
                                    <td>{{ $etudiant->specialite ?? '—' }}</td>
                                    <td>
                                        @if($etudiant->nbreEmprunts == 0)
                                            <span class="badge badge-secondary">{{ $etudiant->nbreEmprunts }}</span>
                                        @elseif($etudiant->nbreEmprunts <= 3)
                                            <span class="badge badge-success">{{ $etudiant->nbreEmprunts }}</span>
                                        @else
                                            <span class="badge badge-warning">{{ $etudiant->nbreEmprunts }}</span>
                                        @endif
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
            const universityFilter = document.querySelector('.filter-select:nth-child(2)');
            const specialityFilter = document.querySelector('.filter-select:nth-child(3)');
            const empruntsFilter = document.querySelector('.filter-select:nth-child(4)');
            const tableRows = document.querySelectorAll('tbody tr');
            
            function applyFilters() {
                const searchText = searchInput.value.toLowerCase();
                const universityValue = universityFilter.value;
                const specialityValue = specialityFilter.value;
                const empruntsValue = empruntsFilter.value;
                
                tableRows.forEach(row => {
const id = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const university = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    const speciality = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    const emprunts = parseInt(row.querySelector('td:nth-child(5)').textContent);
                    
                    let searchMatch = true;
                    let universityMatch = true;
                    let specialityMatch = true;
                    let empruntsMatch = true;
                    
                  if (searchText && !name.includes(searchText) && !id.includes(searchText)) {
    searchMatch = false;
}

                    
                    if (universityValue !== 'Toutes les universités' && !university.includes(universityValue.toLowerCase())) {
                        universityMatch = false;
                    }
                    
                    if (specialityValue !== 'Toutes les spécialités' && !speciality.includes(specialityValue.toLowerCase())) {
                        specialityMatch = false;
                    }
                    
                    if (empruntsValue !== 'Tous les emprunts') {
                        if (empruntsValue === '0 emprunt' && emprunts !== 0) empruntsMatch = false;
                        if (empruntsValue === '1-3 emprunts' && (emprunts < 1 || emprunts > 3)) empruntsMatch = false;
                        if (empruntsValue === '4+ emprunts' && emprunts < 4) empruntsMatch = false;
                    }
                    
                    if (searchMatch && universityMatch && specialityMatch && empruntsMatch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            searchInput.addEventListener('input', applyFilters);
            universityFilter.addEventListener('change', applyFilters);
            specialityFilter.addEventListener('change', applyFilters);
            empruntsFilter.addEventListener('change', applyFilters);
        });
    </script>

@endsection
