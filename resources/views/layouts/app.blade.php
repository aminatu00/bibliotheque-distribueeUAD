<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Étudiant - UAD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --uad-blue: #0056b3;
            --uad-light-blue: #e6f0ff;
            --uad-dark-blue: #003a75;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --text-color: #333333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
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
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar modernisée */
        .sidebar {
            width: 280px;
            background: linear-gradient(to bottom, var(--uad-blue), var(--uad-dark-blue));
            color: white;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            box-shadow: var(--shadow);
            z-index: 100;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo {
            width: 60px;
            height: 60px;
            background: var(--white) url('images/logo.jpeg') no-repeat center center;
            background-size: contain;
            border-radius: 50%;
            margin-right: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .nav-links {
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-item:hover, .nav-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .nav-item i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .logout-btn i {
            margin-right: 12px;
        }

        /* Contenu principal */
        .main-content {
            margin-left: 280px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Topbar modernisée */
        .topbar {
            background-color: var(--white);
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .welcome-text {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--uad-dark-blue);
        }

        .welcome-text span {
            color: var(--uad-blue);
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--uad-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }

        /* Contenu */
        .content {
            padding: 2.5rem;
            flex: 1;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .card {
            background-color: var(--white);
            border-radius: 12px;
            padding: 1.8rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background-color: var(--uad-light-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            color: var(--uad-blue);
            font-size: 1.5rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: var(--uad-dark-blue);
        }

        .card-description {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--uad-blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--uad-dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn i {
            margin-right: 8px;
        }

        /* Section de bienvenue */
        .welcome-section {
            background: linear-gradient(to right, var(--uad-blue), var(--uad-dark-blue));
            border-radius: 12px;
            padding: 2rem;
            color: white;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(25deg);
        }

        .welcome-title {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .welcome-subtitle {
            opacity: 0.9;
            margin-bottom: 1.5rem;
            position: relative;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 230px;
            }
            
            .main-content {
                margin-left: 230px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: var(--transition);
                width: 270px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1000;
                background: var(--uad-blue);
                color: white;
                width: 40px;
                height: 40px;
                border-radius: 5px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                box-shadow: var(--shadow);
            }
            
            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 99;
                display: none;
            }
            
            .overlay.active {
                display: block;
            }
        }
         




        :root {
            --uad-blue: #0056b3;
            --uad-light-blue: #e6f0ff;
            --uad-dark-blue: #003a75;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --text-color: #333333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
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
        }

        .library-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .page-title {
            color: var(--uad-dark-blue);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--uad-blue);
            border-radius: 2px;
        }

        .page-subtitle {
            color: #666;
            margin-top: 1.5rem;
        }

        /* Filtres et recherche */
        .library-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 250px;
        }

        .search-input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .search-input:focus {
            border-color: var(--uad-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.2);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background-color: var(--white);
            min-width: 180px;
        }

        /* Grille des livres */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .book-card {
            background-color: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .book-image {
            height: 220px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }

        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .book-card:hover .book-image img {
            transform: scale(1.05);
        }

        .book-info {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--uad-dark-blue);
            margin-bottom: 0.8rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: #666;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
        }

        .book-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.8rem;
            margin-bottom: 1.2rem;
        }

        .book-detail {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 0.2rem;
        }

        .detail-value {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .book-stock {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            background-color: var(--uad-light-blue);
            color: var(--uad-blue);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.2rem;
            align-self: flex-start;
        }

        .book-stock i {
            margin-right: 5px;
        }

        .borrow-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 10px;
            background-color: var(--uad-blue);
            color: var(--white);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: auto;
        }

        .borrow-btn:hover {
            background-color: var(--uad-dark-blue);
        }

        .borrow-btn i {
            margin-right: 8px;
        }

        /* Alertes */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        .pagination-item {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            border-radius: 8px;
            background-color: var(--white);
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .pagination-item.active, .pagination-item:hover {
            background-color: var(--uad-blue);
            color: var(--white);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .library-controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box, .filter-select {
                width: 100%;
            }
            
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .library-container {
                padding: 1.5rem;
            }
            
            .books-grid {
                grid-template-columns: 1fr;
            }
            
            .book-details {
                grid-template-columns: 1fr;
            }
        }
   

        :root {
            --uad-blue: #0056b3;
            --uad-light-blue: #e6f0ff;
            --uad-dark-blue: #003a75;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --text-color: #333333;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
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
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--uad-light-blue);
        }

        .page-title {
            color: var(--uad-dark-blue);
            font-size: 2rem;
            position: relative;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 60px;
            height: 4px;
            background-color: var(--uad-blue);
            border-radius: 2px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: var(--white);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn i {
            margin-right: 8px;
        }

        /* Cartes d'emprunts */
        .loans-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .loan-card {
            background-color: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--uad-blue);
            position: relative;
            overflow: hidden;
        }

        .loan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .loan-status {
            position: absolute;
            top: 0;
            right: 0;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            border-bottom-left-radius: 8px;
        }

        .status-returned {
            background-color: var(--success-color);
            color: white;
        }

        .status-current {
            background-color: var(--uad-blue);
            color: white;
        }

        .status-late {
            background-color: var(--danger-color);
            color: white;
        }

        .loan-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--uad-dark-blue);
            margin-bottom: 1rem;
            padding-right: 80px;
        }

        .loan-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.2rem;
        }

        .loan-detail {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.3rem;
        }

        .detail-value {
            font-size: 1rem;
            font-weight: 500;
        }

        .library-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            background-color: var(--uad-light-blue);
            color: var(--uad-blue);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .library-badge i {
            margin-right: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .empty-icon {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }

        .empty-text {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .loans-container {
                grid-template-columns: 1fr;
            }
            
            .loan-details {
                grid-template-columns: 1fr;
            }
        }

    </style>
    
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"></div>
            <div class="sidebar-title">UAD Bibliothèque</div>
        </div>
        
        <div class="nav-links">
            <a href="{{ route('bibliotheque.uad') }}" class="nav-item">
                <i class="fas fa-book"></i>
                <span>Catalogue</span>
            </a>
            <a href="{{ route('mes.emprunts.uad') }}" class="nav-item active">
                <i class="fas fa-clipboard-list"></i>
                <span>Mes emprunts</span>
            </a>
            <!-- <a href="#" class="nav-item">
                <i class="fas fa-history"></i>
                <span>Historique</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-user-cog"></i>
                <span>Mon profil</span>
            </a> -->
        </div>
        
        <div class="sidebar-footer">
            <a href="{{ route('logout.uad') }}" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </div>

    <!-- Menu toggle pour mobile -->
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="overlay" id="overlay"></div>

    <!-- Contenu principal -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="welcome-text">Bonjour, <span>{{ $etudiant->nom }}</span></div>
            <div class="user-info">
                <div class="user-avatar">{{ substr($etudiant->nom, 0, 1) }}</div>
            </div>
        </div>

        <!-- Contenu -->
        <div class="content">

            <div>
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        // Menu toggle pour mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        });
        
        document.getElementById('overlay').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.remove('active');
            this.classList.remove('active');
        });
    </script>
</body>
</html>