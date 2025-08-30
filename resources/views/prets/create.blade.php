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
        } */
        
        .admin-containerj {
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
        
        /* Info boxes */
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
    <div class="admin-containerj">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-exchange-alt"></i> Ajouter un prêt (UAD)</h1>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=Admin+UAD&background=0D8ABC&color=fff" alt="Admin">
                <span>Administrateur UAD</span>
            </div>
        </div>

        <!-- Navigation -->
        <div style="margin-bottom: 20px;">
            <a href="{{ route('prets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i>
                Nouveau prêt
            </div>
            <div class="card-body">
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Information :</strong> La date de retour sera calculée automatiquement (15 jours après la date d'emprunt).
                </div>

                <form method="POST" action="{{ route('prets.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="idEtud">Étudiant :</label>
                        <select name="idEtud" id="idEtud" class="form-control" required>
                            <option value="">-- Sélectionner un étudiant --</option>
                            @foreach($etudiants as $etud)
                                <option value="{{ $etud->idEtud }}">{{ $etud->nom }} ({{ $etud->universite }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="idOuv">Ouvrage :</label>
                        <select name="idOuv" id="idOuv" class="form-control" required>
                            <option value="">-- Sélectionner un ouvrage --</option>
                            @foreach($ouvrages as $ouv)
                                <option value="{{ $ouv->idOuv }}" data-stock="{{ $ouv->stock }}">
                                    {{ $ouv->titre }} (Stock : {{ $ouv->stock }})
                                </option>
                            @endforeach
                        </select>
                        <div id="stock-message" style="margin-top: 8px; font-size: 0.9rem; display: none;"></div>
                    </div>

                    <div class="form-group">
                        <label for="date_emprunt">Date d'emprunt :</label>
                        <input type="date" name="date_emprunt" id="date_emprunt" class="form-control" required 
                               value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label for="date_retour_prevue">Date de retour prévue :</label>
                        <input type="date" id="date_retour_prevue" class="form-control" readonly
                               value="{{ date('Y-m-d', strtotime('+15 days')) }}">
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('prets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer le prêt
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ouvrageSelect = document.getElementById('idOuv');
            const stockMessage = document.getElementById('stock-message');
            const dateEmpruntInput = document.getElementById('date_emprunt');
            const dateRetourInput = document.getElementById('date_retour_prevue');
            
            // Afficher un message sur le stock
            ouvrageSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const stock = selectedOption.getAttribute('data-stock');
                
                if (stock && stock <= 0) {
                    stockMessage.textContent = '⚠️ Cet ouvrage n\'est plus disponible en stock.';
                    stockMessage.style.color = 'var(--error)';
                    stockMessage.style.display = 'block';
                } else if (stock && stock < 5) {
                    stockMessage.textContent = 'ℹ️ Stock faible. Seulement ' + stock + ' exemplaire(s) disponible(s).';
                    stockMessage.style.color = 'var(--warning)';
                    stockMessage.style.display = 'block';
                } else {
                    stockMessage.style.display = 'none';
                }
            });
            
            // Calculer la date de retour prévue
            dateEmpruntInput.addEventListener('change', function() {
                if (this.value) {
                    const empruntDate = new Date(this.value);
                    const retourDate = new Date(empruntDate);
                    retourDate.setDate(retourDate.getDate() + 15); // 15 jours de prêt
                    
                    // Formater la date au format YYYY-MM-DD pour l'input date
                    const formattedDate = retourDate.toISOString().split('T')[0];
                    dateRetourInput.value = formattedDate;
                }
            });
            
            // Valider que la date d'emprunt n'est pas dans le futur
            dateEmpruntInput.addEventListener('blur', function() {
                const today = new Date().toISOString().split('T')[0];
                if (this.value > today) {
                    alert('La date d\'emprunt ne peut pas être dans le futur.');
                    this.value = today;
                    
                    // Recalculer la date de retour
                    const empruntDate = new Date(this.value);
                    const retourDate = new Date(empruntDate);
                    retourDate.setDate(retourDate.getDate() + 15);
                    const formattedDate = retourDate.toISOString().split('T')[0];
                    dateRetourInput.value = formattedDate;
                }
            });
        });
    </script>

@endsection
