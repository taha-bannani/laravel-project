{{-- resources/views/auth/admin-login.blade.php --}}
{{-- resources/views/auth/professeur-login.blade.php --}}
{{-- resources/views/auth/etudiant-login.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - EduTime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            display: flex;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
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
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .login-left-content {
            position: relative;
            z-index: 1;
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 2rem;
        }

        .login-logo i {
            font-size: 3rem;
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .login-logo h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .login-left h2 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .login-left p {
            font-size: 1.05rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .login-right {
            flex: 1;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 2.5rem;
        }

        .login-header h3 {
            font-size: 1.8rem;
            color: #1F2937;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #6B7280;
            font-size: 0.95rem;
        }

        .role-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            padding: 0.9rem 1.2rem;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 1.1rem;
        }

        .input-group .form-control {
            padding-left: 3rem;
        }

        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 2rem 0;
            color: #9CA3AF;
            font-size: 0.85rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E5E7EB;
        }

        .divider span {
            padding: 0 1rem;
        }

        .other-logins {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .other-login-btn {
            flex: 1;
            padding: 0.7rem;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            text-decoration: none;
            color: #6B7280;
            font-weight: 500;
            font-size: 0.85rem;
            text-align: center;
            transition: all 0.3s;
        }

        .other-login-btn:hover {
            border-color: #667eea;
            color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                padding: 2rem;
            }

            .login-right {
                padding: 2rem;
            }

            .login-logo i {
                font-size: 2rem;
                padding: 15px;
            }

            .login-logo h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="login-left-content">
                <div class="login-logo">
                    <i class="bi bi-calendar-check"></i>
                    <h1>EduTime</h1>
                </div>
                <h2>Bienvenue sur la plateforme de gestion des emplois du temps</h2>
                <p>Gérez facilement vos emplois du temps, vos salles et vos plannings académiques en toute simplicité.</p>
            </div>
        </div>

        <div class="login-right">
            @php
                $role = '';
                $routeName = '';
                if(request()->is('admin/*')) {
                    $role = 'Administrateur';
                    $routeName = 'admin.login';
                } elseif(request()->is('professeur/*')) {
                    $role = 'Professeur';
                    $routeName = 'professeur.login';
                } else {
                    $role = 'Étudiant';
                    $routeName = 'etudiant.login';
                }
            @endphp

            <div class="login-header">
                <span class="role-badge">
                    <i class="bi bi-person-circle me-1"></i> {{ $role }}
                </span>
                <h3>Connexion</h3>
                <p>Entrez vos identifiants pour accéder à votre espace</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route($routeName) }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Adresse email</label>
                    <div class="input-group">
                        <i class="input-icon bi bi-envelope"></i>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="votre.email@example.com" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <i class="input-icon bi bi-lock"></i>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Se connecter
                </button>
            </form>

            <div class="divider">
                <span>Autres espaces</span>
            </div>

            <div class="other-logins">
                @if($role !== 'Administrateur')
                    <a href="{{ route('admin.login') }}" class="other-login-btn">
                        <i class="bi bi-shield-check me-1"></i> Admin
                    </a>
                @endif
                @if($role !== 'Professeur')
                    <a href="{{ route('professeur.login') }}" class="other-login-btn">
                        <i class="bi bi-person-badge me-1"></i> Professeur
                    </a>
                @endif
                @if($role !== 'Étudiant')
                    <a href="{{ route('etudiant.login') }}" class="other-login-btn">
                        <i class="bi bi-mortarboard me-1"></i> Étudiant
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>