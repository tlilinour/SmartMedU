<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de gestion médicale universitaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .hero h1 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.3rem;
            color: #555;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .features {
            margin-top: 60px;
            padding: 40px 0;
        }
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .feature-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }
        .btn-group-custom {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        .btn-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-primary-custom {
            background: #0d6efd;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .role-section {
            margin-top: 60px;
            padding: 40px 0;
        }
        .role-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
        }
        .role-card:nth-child(1) { border-left-color: #0d6efd; } /* Étudiant */
        .role-card:nth-child(2) { border-left-color: #198754; } /* Médecin */
        .role-card:nth-child(3) { border-left-color: #dc3545; } /* Admin */
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            .hero p {
                font-size: 1.1rem;
            }
            .btn-group-custom {
                flex-direction: column;
                align-items: center;
            }
            .btn-custom {
                width: 100%;
                max-width: 280px;
            }
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            .action-buttons .btn {
                width: 100%;
                max-width: 200px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU</h3>
        <nav class="me-3">
            <a href="{{ route('home') }}" class="text-white me-3 text-decoration-none fw-bold">Accueil</a>
            <a href="{{ route('login') }}" class="text-white me-3 text-decoration-none fw-bold">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-light text-primary fw-bold">Inscription</a>
        </nav>
    </header>

    <main class="container">
        <!-- Section Hero -->
        <section class="hero shadow-sm">
            <h1>Bienvenue sur SmartMedU</h1>
            <p>La plateforme intelligente de gestion des rendez-vous médicaux universitaires.<br>
               Simplifiez votre parcours de santé avec notre solution complète et sécurisée.</p>
            
            <!-- BOUTONS PRINCIPAUX -->
            <div class="btn-group-custom">
                <a href="{{ route('register') }}?role=student" class="btn btn-primary btn-custom btn-primary-custom">
                    Espace Étudiant
                </a>
                <a href="{{ route('register.doctor') }}" class="btn btn-success btn-custom">
                    Espace Médecin
                </a>
                <a href="{{ route('register.admin') }}" class="btn btn-danger btn-custom">
                    Espace Administrateur
                </a>
            </div>
        </section>

        <!-- Section Rôles -->
        <section class="role-section">
            <h2 class="text-center mb-5">Nos Espaces Utilisateurs</h2>
            <div class="row">
                <!-- Carte Étudiant -->
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <h4>Étudiant</h4>
                        <p class="text-muted">
                            Réservez vos rendez-vous médicaux, consultez votre historique et bénéficiez de l'assistance de notre chatbot IA 24h/24.
                        </p>
                        <a href="{{ route('register') }}?role=student" class="btn btn-outline-primary btn-sm">Créer un compte</a>
                    </div>
                </div>

                <!-- Carte Médecin -->
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M10 16v-1H3.01L3 19c0 1.11.89 2 2 2h14c1.11 0 2-.89 2-2v-4h-7v1h-4zm10-9h-4.01V5l-2-2h-4l-2 2v2H4c-1.1 0-2 .9-2 2v3c0 1.11.89 2 2 2h6v-2h4v2h6c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-6 0h-4V5h4v2z"/>
                            </svg>
                        </div>
                        <h4>Médecin</h4>
                        <p class="text-muted">
                            Gérez votre planning, mettez à jour les dossiers médicaux et recevez des notifications en temps réel.
                        </p>
                        <div class="action-buttons">
                            <a href="{{ route('register.doctor') }}" class="btn btn-primary btn-sm">Créer un compte médecin</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Se connecter</a>
                        </div>
                    </div>
                </div>

                <!-- Carte Administrateur MODIFIÉE -->
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                            </svg>
                        </div>
                        <h4>Administrateur</h4>
                        <p class="text-muted">
                            Supervisez l'ensemble de la plateforme, gérez les comptes utilisateurs et générez des rapports détaillés.
                        </p>
                        <div class="action-buttons">
                            <a href="{{ route('register.admin') }}" class="btn btn-danger btn-sm">Créer un compte admin</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm">Se connecter</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Fonctionnalités -->
        <section class="features">
            <h2 class="text-center mb-5">Fonctionnalités Principales</h2>
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm0 4c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm6 12H6v-1.4c0-2 4-3.1 6-3.1s6 1.1 6 3.1V19z"/>
                            </svg>
                        </div>
                        <h5>Gestion de Rendez-vous</h5>
                        <p class="text-muted">Planification et gestion simplifiée des consultations médicales</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M19 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h4l3 3 3-3h4c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-5.12 10.88L12 17l-1.88-4.12L6 11l4.12-1.88L12 5l1.88 4.12L18 11l-4.12 1.88z"/>
                            </svg>
                        </div>
                        <h5>Chatbot IA</h5>
                        <p class="text-muted">Assistance intelligente 24h/24 pour vos questions santé</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
                            </svg>
                        </div>
                        <h5>Dossiers Médicaux</h5>
                        <p class="text-muted">Historique complet et sécurisé des consultations</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                            </svg>
                        </div>
                        <h5>Notifications</h5>
                        <p class="text-muted">Alertes en temps réel pour tous les acteurs</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>