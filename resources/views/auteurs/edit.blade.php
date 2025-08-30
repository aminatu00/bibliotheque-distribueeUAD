@extends('layouts.admin')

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
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        } */
        
        .admin-containerka {
            width: 100%;
            max-width: 600px;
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
        
        /* Info Box */
        .info-box {
            background-color: #E3F2FD;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-blue);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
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
    <div class="admin-containerka">
        <!-- Header -->
       

        <!-- Navigation -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('auteurs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-pen"></i>
                Modification de l'auteur
            </div>
            <div class="card-body">
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Information :</strong> Vous modifiez les informations de l'auteur "{{ $auteur->nom_auteur }}".
                </div>

                <form method="POST" action="{{ route('auteurs.update', $auteur->idAut) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nom_auteur">Nom de l'auteur :</label>
                        <input type="text" id="nom_auteur" name="nom_auteur" class="form-control" value="{{ $auteur->nom_auteur }}" required>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('auteurs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Script pour améliorer l'expérience utilisateur
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter un effet de focus sur le champ de formulaire
            const nomAuteurInput = document.getElementById('nom_auteur');
            const originalValue = nomAuteurInput.value;
            
            nomAuteurInput.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            nomAuteurInput.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
            
            // Confirmation avant annulation
            document.querySelector('.btn-secondary').addEventListener('click', function(e) {
                const currentValue = document.getElementById('nom_auteur').value;
                
                if (currentValue !== originalValue) {
                    e.preventDefault();
                    if (confirm('Voulez-vous vraiment annuler ? Les modifications non enregistrées seront perdues.')) {
                        window.location.href = "{{ route('auteurs.index') }}";
                    }
                }
            });
            
            // Mettre le focus et sélectionner le texte dans le champ nom_auteur au chargement de la page
            nomAuteurInput.focus();
            nomAuteurInput.select();
        });
    </script>


@endsection
