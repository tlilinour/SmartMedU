<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        header {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
        }
        .form-section {
            background: white;
            padding: 40px;
            border-radius: 10px;
            margin-top: 40px;
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU</h3>
        <nav class="me-3">
            <a href="{{ route('home') }}" class="text-white me-3">Accueil</a>
            <a href="{{ route('login') }}" class="text-white me-3">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-light text-primary">Inscription</a>
        </nav>
    </header>

    <main class="container form-section shadow-sm">
        <h2 class="text-center mb-4">Connexion à votre compte</h2>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember_me" class="form-check-input">
                <label class="form-check-label" for="remember_me">Se souvenir de moi</label>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-primary">Mot de passe oublié ?</a>
                @endif
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>
</body>
</html>
