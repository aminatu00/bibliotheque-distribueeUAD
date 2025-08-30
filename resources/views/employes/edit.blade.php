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
            padding: 0;
            margin: 0;
        }
        
        .admin-containercc {
            max-width: 800px;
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
            gap: 10px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
            text-decoration: none;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            gap: 10px;
        }
        
        /* Two columns layout */
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-col {
            flex: 1;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-containercc">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-user-edit"></i> Modifier un employé (UAD)</h1>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=Admin+UAD&background=0D8ABC&color=fff" alt="Admin">
                <span>Administrateur UAD</span>
            </div>
        </div>

        <!-- Navigation -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('employes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-tie"></i>
                Informations de l'employé
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('employes.update', $employe->idEmp) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="nom">Nom :</label>
                                <input type="text" id="nom" name="nom" class="form-control" value="{{ $employe->nom }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="adresse">Adresse :</label>
                        <input type="text" id="adresse" name="adresse" class="form-control" value="{{ $employe->adresse }}">
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="statut">Statut :</label>
                                <select id="statut" name="statut" class="form-control" required>
                                    <option value="Bibliothécaire" {{ $employe->statut === 'Bibliothécaire' ? 'selected' : '' }}>Bibliothécaire</option>
                                    <option value="Assistant" {{ $employe->statut === 'Assistant' ? 'selected' : '' }}>Assistant</option>
                                    <option value="Administratif" {{ $employe->statut === 'Administratif' ? 'selected' : '' }}>Administratif</option>
                                    <option value="Stagiaire" {{ $employe->statut === 'Stagiaire' ? 'selected' : '' }}>Stagiaire</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="bibliotheque">Bibliothèque :</label>
                                <select id="bibliotheque" name="bibliotheque" class="form-control" required>
                                    <option value="UAD" {{ $employe->bibliotheque === 'UAD' ? 'selected' : '' }}>UAD</option>
                                    <option value="UGB" {{ $employe->bibliotheque === 'UGB' ? 'selected' : '' }}>UGB</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('employes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Script pour améliorer l'expérience utilisateur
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
            document.querySelector('.btn-secondary').addEventListener('click', function(e) {
                const nom = document.getElementById('nom').value;
                const adresse = document.getElementById('adresse').value;
                const statut = document.getElementById('statut').value;
                const bibliotheque = document.getElementById('bibliotheque').value;
                
                const originalNom = "{{ $employe->nom }}";
                const originalAdresse = "{{ $employe->adresse }}";
                const originalStatut = "{{ $employe->statut }}";
                const originalBibliotheque = "{{ $employe->bibliotheque }}";
                
                if (nom !== originalNom || adresse !== originalAdresse || 
                    statut !== originalStatut || bibliotheque !== originalBibliotheque) {
                    e.preventDefault();
                    if (confirm('Voulez-vous vraiment annuler ? Les modifications non enregistrées seront perdues.')) {
                        window.location.href = "{{ route('employes.index') }}";
                    }
                }
            });
        });
    </script>

@endsection