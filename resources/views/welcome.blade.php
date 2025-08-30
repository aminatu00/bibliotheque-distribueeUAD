<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail Bibliothèque UAD - Université Alioune DIOP de Bambey</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>
<body>
    <!-- En-tête avec les boutons de connexion en haut à droite -->
    <header>
        <div class="logo-container">
            <div class="logo"></div>
            <div class="university-name">Université Alioune DIOP </div>
        </div>
        <div class="auth-buttons">
            <a href="{{ route('login.uad.form') }}" class="btn btn-outline"><i class="fas fa-user-graduate"></i> Connexion UAD</a>
            <a href="{{ route('admin.login') }}" class="btn btn-primary"><i class="fas fa-lock"></i> Espace Admin</a>
        </div>
    </header>

    <!-- Texte directement sur l'image -->
    <!-- <div class="text-overlay">
        <h2>Le Savoir au Cœur du Développement</h2>
        <p>Découvrez notre collection de plus de 50 000 ouvrages académiques</p>
    </div> -->

    <!-- Contenu principal -->
    <main class="main-content">
        <div class="welcome-card">
            <h1>Bienvenue sur la plateforme des bibliothèques</h1>
            <p>Accédez à des milliers d'ouvrages académiques et de ressources pédagogiques des universités UAD et UGB. Empruntez, consultez et découvrez notre collection variée.</p>
            
            <div class="university-badge">
                Université Alioune DIOP 
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <!-- <footer>
        <div class="copyright">
            &copy; 2025 Université Alioune DIOP de Bambey - Tous droits réservés
        </div>
    </footer> -->
</body>
</html>