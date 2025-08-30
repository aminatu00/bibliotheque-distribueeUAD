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
        
        .admin-containeru {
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
        
        /* Image Preview */
        .image-preview {
            margin-top: 10px;
        }
        
        .image-preview img {
            max-width: 150px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-containeru">
        <!-- Header -->
       

        <!-- Navigation -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('ouvrages.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i>
                Informations de l'ouvrage
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('ouvrages.update', $ouvrage->idOuv) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="titre">Titre :</label>
                                <input type="text" id="titre" name="titre" class="form-control" value="{{ $ouvrage->titre }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="idAut">Auteur :</label>
                                <select name="idAut" id="idAut" class="form-control" required>
                                    @foreach($auteurs as $auteur)
                                        <option value="{{ $auteur->idAut }}" {{ $auteur->idAut == $ouvrage->idAut ? 'selected' : '' }}>
                                            {{ $auteur->nom_auteur }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="editeur">Éditeur :</label>
                                <input type="text" id="editeur" name="editeur" class="form-control" value="{{ $ouvrage->editeur }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="annee">Année :</label>
                                <input type="number" id="annee" name="annee" class="form-control" value="{{ $ouvrage->annee }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="domaine">Domaine :</label>
                                <input type="text" id="domaine" name="domaine" class="form-control" value="{{ $ouvrage->domaine }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="stock">Stock :</label>
                                <input type="number" id="stock" name="stock" class="form-control" value="{{ $ouvrage->stock }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="site">Site :</label>
                        <input type="text" id="site" name="site" class="form-control" value="{{ $ouvrage->site }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="image">Changer l'image (facultatif) :</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        @if ($ouvrage->image)
                            <div class="image-preview">
                                <p>Image actuelle :</p>
                                <img src="{{ asset('storage/' . $ouvrage->image) }}" alt="Couverture de l'ouvrage">
                            </div>
                        @endif
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('ouvrages.index') }}" class="btn btn-secondary">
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
        // Preview image before upload
        document.getElementById('image').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                const previewArea = document.querySelector('.image-preview') || document.createElement('div');
                
                if (!document.querySelector('.image-preview')) {
                    previewArea.className = 'image-preview';
                    document.querySelector('.form-group:last-child').appendChild(previewArea);
                }
                
                previewArea.innerHTML = '<p>Nouvelle image :</p>';
                
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = "Nouvelle couverture";
                    previewArea.appendChild(img);
                }
                
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>

@endsection
