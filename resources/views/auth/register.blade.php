<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - SmartMedU</title>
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
        <h2 class="text-center mb-4">Créer un compte</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- CHAMP CACHÉ POUR LE RÔLE -->
            <input type="hidden" name="role" value="{{ request()->query('role', 'student') }}">

            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('login') }}" class="text-primary">Déjà inscrit ?</a>
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>
</body>
</html>