<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Médecin - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        .register-header {
            background: #0d6efd;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .register-body {
            padding: 30px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .btn-register {
            background: #0d6efd;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-register:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .alert ul {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="register-container">
                    <div class="register-header">
                        <h2><i class="fas fa-user-md me-2"></i>SmartMedU</h2>
                        <p class="mb-0">Inscription Médecin</p>
                    </div>
                    
                    <div class="register-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <input type="hidden" name="role" value="doctor">

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Dr. Nom Prénom">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email professionnel</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="exemple@hopital.tn">
                            </div>

                            <div class="mb-3">
                                <label for="medical_license" class="form-label">Numéro de licence médicale</label>
                                <input type="text" class="form-control" id="medical_license" name="medical_license" value="{{ old('medical_license') }}" required placeholder="Votre numéro de licence">
                            </div>

                            <div class="mb-3">
                                <label for="specialty" class="form-label">Spécialité</label>
                                <select class="form-control" id="specialty" name="specialty" required>
                                    <option value="">Choisir une spécialité</option>
                                    <option value="Médecine générale" {{ old('specialty') == 'Médecine générale' ? 'selected' : '' }}>Médecine générale</option>
                                    <option value="Cardiologie" {{ old('specialty') == 'Cardiologie' ? 'selected' : '' }}>Cardiologie</option>
                                    <option value="Dermatologie" {{ old('specialty') == 'Dermatologie' ? 'selected' : '' }}>Dermatologie</option>
                                    <option value="Pédiatrie" {{ old('specialty') == 'Pédiatrie' ? 'selected' : '' }}>Pédiatrie</option>
                                    <option value="Gynécologie" {{ old('specialty') == 'Gynécologie' ? 'selected' : '' }}>Gynécologie</option>
                                    <option value="Psychiatrie" {{ old('specialty') == 'Psychiatrie' ? 'selected' : '' }}>Psychiatrie</option>
                                    <option value="Radiologie" {{ old('specialty') == 'Radiologie' ? 'selected' : '' }}>Radiologie</option>
                                    <option value="Chirurgie" {{ old('specialty') == 'Chirurgie' ? 'selected' : '' }}>Chirurgie</option>
                                    <option value="Autre" {{ old('specialty') == 'Autre' ? 'selected' : '' }}>Autre spécialité</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required placeholder="Minimum 8 caractères">
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Répétez votre mot de passe">
                            </div>

                            <button type="submit" class="btn btn-register mb-3">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire en tant que médecin
                            </button>

                            <div class="text-center">
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i>Déjà inscrit ? Se connecter
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="footer mt-3">
                    <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>