<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - SmartMedU</title>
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
        .logo {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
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
        <div class="text-center mb-4">
            <div class="logo bg-primary rounded-circle d-inline-flex align-items-center justify-content-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="white" class="bi bi-key" viewBox="0 0 16 16">
                    <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8zm4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5z"/>
                    <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
            </div>
            <h2 class="mb-3">Mot de passe oublié</h2>
        </div>

        <div class="mb-4 text-muted">
            {{ __('Vous avez oublié votre mot de passe ? Aucun problème. Indiquez-nous simplement votre adresse email et nous vous enverrons un lien de réinitialisation de mot de passe qui vous permettra d\'en choisir un nouveau.') }}
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('login') }}" class="text-primary">Retour à la connexion</a>
                <button type="submit" class="btn btn-primary">
                    {{ __('Envoyer le lien de réinitialisation') }}
                </button>
            </div>
        </form>
    </main>

    <footer>
        <p>© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>
</body>
</html>