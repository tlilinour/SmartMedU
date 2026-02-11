<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Médecin - SmartMedU</title>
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
        .dashboard-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .stats-card:hover {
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
        .feature-icon i {
            font-size: 2rem;
            color: white;
        }
        .quick-action {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .quick-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: inherit;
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
        .alert-pending {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-text {
            color: #6c757d;
            font-size: 0.9rem;
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .stats-card {
                padding: 20px;
            }
            .quick-action {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3"><i class="fas fa-user-md me-2"></i>SmartMedU - Espace Médecin</h3>
        <nav class="me-3">
            <a href="{{ route('doctor.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('doctor.schedule-slots') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-clock me-1"></i>Mes Créneaux
            </a>
            <a href="{{ route('doctor.my-appointments') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-list me-1"></i>Mes RDV
            </a>
            <a href="{{ route('doctor.messages') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-envelope me-1"></i>Messagerie
            </a>
            
            <!-- DÉCONNEXION SIMPLE -->
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-light text-primary fw-bold">
        <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
    </button>
</form>
            </form>
        </nav>
    </header>

    <main class="container">
        <!-- Section Tableau de Bord -->
        <section class="dashboard-section shadow-sm">
            <h1 class="text-center mb-5">Tableau de Bord Médecin</h1>
            
            <!-- Message de statut en attente -->
            @if(Auth::user()->status === 'pending')
                <div class="alert-pending text-center">
                    <i class="fas fa-clock fa-2x mb-3"></i>
                    <h4 class="mb-2">Compte en attente de validation</h4>
                    <p class="mb-0">Votre compte médecin est en attente de validation par l'administrateur.</p>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Cartes de statistiques AVEC NOUVELLES FONCTIONNALITÉS -->
            
            <!-- Actions rapides AVEC NOUVELLES FONCTIONNALITÉS -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="text-center mb-4">Actions Rapides</h3>
                    <div class="row">
                        <!-- Gérer SON agenda -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.schedule-slots') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <h5 class="mt-3">Mon Agenda</h5>
                                    <p class="text-muted">Gérer mes créneaux</p>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Voir SES rendez-vous -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.my-appointments') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-list-alt"></i>
                                    </div>
                                    <h5 class="mt-3">Mes Rendez-vous</h5>
                                    <p class="text-muted">Voir mes consultations</p>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Gérer SES consultations -->
                        <!-- <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.consultations') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-stethoscope"></i>
                                    </div>
                                    <h5 class="mt-3">Consultations</h5>
                                    <p class="text-muted">Gérer mes consultations</p>
                                </div>
                            </a>
                        </div> -->
                        
                        <!-- Rédiger comptes-rendus -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.medical-reports') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <h5 class="mt-3">Comptes-rendus</h5>
                                    <p class="text-muted">Rédiger rapports médicaux</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <!-- Messagerie -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.messages') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <h5 class="mt-3">Messagerie</h5>
                                    <p class="text-muted">Messages et communications</p>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Nouveau message -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('doctor.messages.create') }}" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-paper-plane"></i>
                                    </div>
                                    <h5 class="mt-3">Nouveau Message</h5>
                                    <p class="text-muted">Envoyer un message</p>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Notifications -->
                      
                        
                        <!-- Profil -->
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="#" class="quick-action">
                                <div class="text-center">
                                    <div class="feature-icon">
                                        <i class="fas fa-user-md"></i>
                                    </div>
                                    <h5 class="mt-3">Mon Profil</h5>
                                    <p class="text-muted">Gérer mon compte</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations médecin -->
            <div class="row">
                <div class="col-12">
                    <div class="quick-action">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="text-primary mb-3">
                                    <i class="fas fa-user-md me-2"></i>
                                    Bienvenue Dr. {{ Auth::user()->name }}
                                </h4>
                                <p class="mb-2">
                                    <strong>Spécialité :</strong> 
                                    <span class="text-success">{{ Auth::user()->specialty ?? 'Non spécifiée' }}</span>
                                </p>
                                <p class="mb-2">
                                    <strong>Licence médicale :</strong> 
                                    <span class="text-info">{{ Auth::user()->medical_license ?? 'Non renseignée' }}</span>
                                </p>
                                <p class="mb-0">
                                    <strong>Statut :</strong> 
                                    @if(Auth::user()->status === 'pending')
                                        <span class="badge bg-warning">En attente de validation</span>
                                    @elseif(Auth::user()->status === 'active')
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Suspendu</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="feature-icon mx-auto">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <p class="mt-2 text-muted">
                                    <small>Médecin depuis {{ Auth::user()->created_at->format('d/m/Y') }}</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section RDV du jour -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="quick-action">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-calendar-day me-2"></i>
                            Aujourd'hui - {{ now()->format('d/m/Y') }}
                        </h5>
                        <div class="row text-center">
                            <div class="col-md-4">
                                <h6 class="text-success">Consultations prévues</h6>
                                <p class="stat-number text-success">{{ $todayConsultations ?? 0 }}</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-primary">Messages non lus</h6>
                                <p class="stat-number text-primary">{{ $unreadEmails ?? 0 }}</p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-info">Créneaux disponibles</h6>
                                <p class="stat-number text-info">{{ $availableSlots ?? 0 }}</p>
                            </div>
                        </div>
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