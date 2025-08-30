<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Bibliothèque UAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --uad-blue: #0056b3;
            --uad-light-blue: #e6f0ff;
            --uad-dark-blue: #003a75;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --text-color: #333333;
            --error-color: #dc3545;
            --success-color: #28a745;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-gray);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: url('/images/back.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 86, 179, 0.85) 0%, rgba(255, 255, 255, 0.9) 100%);
            z-index: -1;
        }
        
        .admin-login-container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .admin-login-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .logo-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 1rem;
            background: url('/images/logo.jpeg') no-repeat center center;
            background-size: contain;
        }
        
        .university-name {
            color: var(--uad-blue);
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .admin-title {
            text-align: center;
            color: var(--uad-dark-blue);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .admin-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--uad-blue);
        }
        
        .admin-notice {
            background-color: var(--uad-light-blue);
            border-left: 4px solid var(--uad-blue);
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
        }
        
        .admin-notice h4 {
            color: var(--uad-dark-blue);
            margin-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--uad-dark-blue);
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--uad-blue);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--uad-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.2);
            outline: none;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: var(--uad-blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .btn-login:hover {
            background-color: var(--uad-dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .admin-warning {
            text-align: center;
            margin-top: 1.5rem;
            padding: 1rem;
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            color: #856404;
        }
        
        .admin-warning i {
            color: #ffc107;
            margin-right: 0.5rem;
        }
        
        .copyright {
            text-align: center;
            margin-top: 2rem;
            color: var(--uad-dark-blue);
            font-size: 0.9rem;
        }
        
        @media (max-width: 576px) {
            .admin-login-card {
                padding: 2rem 1.5rem;
            }
            
            .logo {
                width: 80px;
                height: 80px;
            }
            
            .university-name {
                font-size: 1.3rem;
            }
            
            .admin-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-card">
            <div class="logo-header">
                <div class="logo"></div>
                <div class="university-name">Université Alioune DIOP de Bambey</div>
            </div>
            
            <h2 class="admin-title">Connexion Administrateur</h2>
            
            <div class="admin-notice">
                <h4><i class="fas fa-shield-alt"></i> Accès Sécurisé</h4>
                <p>Cette zone est réservée au personnel administratif de la bibliothèque.</p>
            </div>
            
            <form method="POST" action="{{ url('/admin/login') }}">
                @csrf
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-user-shield"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Votre identifiant administrateur" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="input-with-icon">
                        <i class="input-icon fas fa-key"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">Se connecter</button>
            </form>
            
            <div class="admin-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Accès restreint au personnel autorisé uniquement</span>
            </div>
        </div>
        
        <div class="copyright">
            &copy; 2025 Université Alioune DIOP de Bambey - Tous droits réservés
        </div>
    </div>
</body>
</html>