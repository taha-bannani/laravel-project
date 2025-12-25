{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTime - Gestion des Emplois du Temps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 2rem;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(180deg); }
        }

        .content-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1200px;
        }

        .hero-header {
            text-align: center;
            color: white;
            margin-bottom: 4rem;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .logo-icon i {
            font-size: 3rem;
            color: white;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.95;
            font-weight: 400;
            max-width: 700px;
            margin: 0 auto;
        }

        .login-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .login-card:hover::before {
            transform: scaleX(1);
        }

        .login-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .card-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            position: relative;
        }

        .admin-card .card-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .professor-card .card-icon {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }

        .student-card .card-icon {
            background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 0.5rem;
        }

        .card-description {
            color: #6B7280;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .card-button {
            width: 100%;
            padding: 0.9rem;
            border: 2px solid transparent;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .admin-card .card-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .professor-card .card-button {
            background: #10B981;
            color: white;
        }

        .student-card .card-button {
            background: #3B82F6;
            color: white;
        }

        .login-card:hover .card-button {
            transform: scale(1.05);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .feature-item {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            color: white;
            text-align: center;
        }

        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .feature-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .feature-description {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .login-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="content-wrapper">
            <div class="hero-header">
                <div class="logo-container">
                    <div class="logo-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <h1 class="hero-title">EduTime</h1>
                    </div>
                </div>
                <p class="hero-subtitle">
                    Plateforme moderne de gestion des emplois du temps et des salles académiques
                </p>
            </div>

            <div class="login-cards">
                <a href="{{ route('admin.login') }}" class="login-card admin-card">
                    <div class="card-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3 class="card-title">Administrateur</h3>
                    <p class="card-description">
                        Gérez les professeurs, groupes, modules, salles et planifiez les séances
                    </p>
                    <button class="card-button">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Accéder</span>
                    </button>
                </a>

                <a href="{{ route('professeur.login') }}" class="login-card professor-card">
                    <div class="card-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h3 class="card-title">Professeur</h3>
                    <p class="card-description">
                        Consultez votre emploi du temps et gérez vos modules d'enseignement
                    </p>
                    <button class="card-button">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Accéder</span>
                    </button>
                </a>

                <a href="{{ route('etudiant.login') }}" class="login-card student-card">
                    <div class="card-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h3 class="card-title">Étudiant</h3>
                    <p class="card-description">
                        Accédez à l'emploi du temps de votre groupe et suivez vos cours
                    </p>
                    <button class="card-button">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Accéder</span>
                    </button>
                </a>
            </div>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="feature-title">Planification Intelligente</h5>
                    <p class="feature-description">
                        Détection automatique des conflits d'emploi du temps
                    </p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5 class="feature-title">Temps Réel</h5>
                    <p class="feature-description">
                        Mises à jour instantanées et notifications
                    </p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h5 class="feature-title">Optimisation</h5>
                    <p class="feature-description">
                        Utilisation optimale des ressources et salles
                    </p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="feature-title">Sécurisé</h5>
                    <p class="feature-description">
                        Authentification sécurisée multi-niveaux
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>