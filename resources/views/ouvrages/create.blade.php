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
        
        .admin-containera {
            max-width: 1000px;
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
        
        .alert-error {
            background-color: #FFEBEE;
            color: var(--error);
            border-left: 4px solid var(--error);
        }
        
        .alert ul {
            margin: 10px 0 0 20px;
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
        
        .form-control[readonly] {
            background-color: #f8f9fa;
            color: var(--text-light);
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
            margin-right: 10px;
            text-decoration: none;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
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
        
        /* Image Preview */
        .image-preview {
            margin-top: 10px;
            display: none;
        }
        
        .image-preview img {
            max-width: 150px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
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
    <div class="admin-containera">
      

        <!-- Navigation -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('ouvrages.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> 
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i>
                Informations du nouvel ouvrage
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('ouvrages.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="titre">Titre :</label>
                                <input type="text" id="titre" name="titre" class="form-control" value="{{ old('titre') }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="idAut">Auteur :</label>
                                <select name="idAut" id="idAut" class="form-control" required>
                                    <option value="">-- Sélectionner un auteur --</option>
                                    @foreach($auteurs as $auteur)
                                        @if(isset($auteur->idAut) && isset($auteur->nom_auteur))
                                            <option value="{{ $auteur->idAut }}" {{ old('idAut') == $auteur->idAut ? 'selected' : '' }}>
                                                {{ $auteur->nom_auteur }} ({{ $auteur->source ?? '' }})
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="editeur">Éditeur :</label>
                                <input type="text" id="editeur" name="editeur" class="form-control" value="{{ old('editeur') }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="annee">Année :</label>
                                <input type="number" id="annee" name="annee" class="form-control" min="1800" max="{{ date('Y') }}" value="{{ old('annee') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="domaine">Domaine :</label>
                                <input type="text" id="domaine" name="domaine" class="form-control" value="{{ old('domaine') }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="stock">Stock :</label>
                                <input type="number" id="stock" name="stock" class="form-control" min="0" value="{{ old('stock', 1) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="site">Site :</label>
                        <input type="text" id="site" name="site" class="form-control" value="UAD" readonly>
                    </div>

                    <div class="form-group">
                        <label for="image">Image du livre :</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <p>Aperçu :</p>
                            <img src="" alt="Aperçu de l'image">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('ouvrages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajouter l'ouvrage
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Preview image before upload
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.querySelector('img').src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(e.target.files[0]);
            } else {
                preview.style.display = 'none';
            }
        });
        
        // Validate year input
        document.getElementById('annee').addEventListener('input', function() {
            const currentYear = new Date().getFullYear();
            if (this.value > currentYear) {
                this.setCustomValidity(`L'année ne peut pas dépasser ${currentYear}`);
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Validate stock input
        document.getElementById('stock').addEventListener('input', function() {
            if (this.value < 0) {
                this.setCustomValidity('Le stock ne peut pas être négatif');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
@endsection
