<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Étudiant - SmartMedU</title>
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
            border-left: 4px solid #0d6efd;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card.appointments {
            border-left-color: #198754;
        }
        .stats-card.messages {
            border-left-color: #0d6efd;
        }
        .stats-card.reports {
            border-left-color: #6f42c1;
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
        .feature-icon.appointments {
            background: #198754;
        }
        .feature-icon.messages {
            background: #0d6efd;
        }
        .feature-icon.reports {
            background: #6f42c1;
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
        .visit-card {
            border-left: 4px solid #0d6efd;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .visit-card:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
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
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion améliorée de la déconnexion
    const logoutForms = document.querySelectorAll('form[action*="logout"]');
    
    logoutForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Confirmation de déconnexion
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                this.submit();
            }
        });
    });
});
</script>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-user-graduate me-2"></i>SmartMedU - Espace Étudiant
        </h3>
        <nav class="me-3">
            <a href="{{ route('student.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('student.appointments') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-calendar-alt me-1"></i>Mes RDV
            </a>
            <a href="{{ route('student.messages') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-envelope me-1"></i>Messagerie
            </a>
            <a href="{{ route('student.chatbot') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-robot me-1"></i>Chatbot
            </a>
            <<a href="{{ route('logout.simple') }}" class="btn btn-light text-primary fw-bold"
   onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?')">
    <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
</a>
        </nav>
    </header>

    <main class="container">
        <!-- Section Tableau de Bord -->
        <section class="dashboard-section shadow-sm">
            <h1 class="text-center mb-5">
                <i class="fas fa-user-graduate me-2"></i>Tableau de Bord Étudiant
            </h1>
            
            <!-- Cartes de statistiques AVEC NOUVELLES FONCTIONNALITÉS -->
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="stats-card messages">
                        <div class="feature-icon messages">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Messages non lus</h4>
                        <div class="stat-number text-primary">{{ $unreadMessages ?? 0 }}</div>
                        <p class="stat-text">Nouveaux messages</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card appointments">
                        <div class="feature-icon appointments">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Mes Rendez-vous</h4>
                        <div class="stat-number text-success">
                            {{ Auth::user()->studentAppointments->count() ?? 0 }}
                        </div>
                        <p class="stat-text">Consultations programmées</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card reports">
                        <div class="feature-icon reports">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <h4>Comptes-rendus</h4>
                        <div class="stat-number text-purple">
                            {{ Auth::user()->studentConsultations()->whereNotNull('diagnosis')->count() ?? 0 }}
                        </div>
                        <p class="stat-text">Documents médicaux</p>
                    </div>
                </div>
            </div>

            <!-- Actions rapides AVEC NOUVELLES FONCTIONNALITÉS -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-bolt me-2"></i>Actions Rapides
                    </h3>
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('student.appointments.book') }}" class="quick-action text-decoration-none">
                                <div class="text-center">
                                    <div class="feature-icon" style="background: #198754;">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <h5 class="mt-3">Prendre RDV</h5>
                                    <p class="text-muted">Nouvelle consultation</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('student.appointments') }}" class="quick-action text-decoration-none">
                                <div class="text-center">
                                    <div class="feature-icon" style="background: #ffc107;">
                                        <i class="fas fa-list"></i>
                                    </div>
                                    <h5 class="mt-3">Mes RDV</h5>
                                    <p class="text-muted">Voir mes rendez-vous</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('student.medical-history') }}" class="quick-action text-decoration-none">
                                <div class="text-center">
                                    <div class="feature-icon" style="background: #0dcaf0;">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <h5 class="mt-3">Historique</h5>
                                    <p class="text-muted">Mes consultations</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('student.chatbot') }}" class="quick-action text-decoration-none">
                                <div class="text-center">
                                    <div class="feature-icon" style="background: #6f42c1;">
                                        <i class="fas fa-robot"></i>
                                    </div>
                                    <h5 class="mt-3">Chatbot IA</h5>
                                    <p class="text-muted">Assistant santé</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dernières visites -->
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-clock me-2"></i>Dernières Consultations
                    </h3>
                    @if($recentVisits->count() > 0)
                        <div class="row">
                            @foreach($recentVisits as $visit)
                                <div class="col-md-6 mb-3">
                                    <div class="visit-card">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold text-primary">Dr. {{ $visit->doctor->name ?? 'Médecin' }}</h6>
                                                <p class="text-muted mb-1">
                                                    <small>
                                                        <i class="fas fa-calendar me-1"></i>
                                                        {{ \Carbon\Carbon::parse($visit->consultation_date)->format('d/m/Y') }}
                                                        à {{ $visit->consultation_time ?? '--:--' }}
                                                    </small>
                                                </p>
                                                <p class="mb-0">
                                                    <strong>Motif :</strong> 
                                                    {{ $visit->symptoms ?? 'Consultation de routine' }}
                                                </p>
                                                @if($visit->diagnosis)
                                                    <p class="mb-0 mt-1">
                                                        <strong>Diagnostic :</strong> 
                                                        {{ Str::limit($visit->diagnosis, 50) }}
                                                    </p>
                                                @endif
                                            </div>
                                            <span class="badge 
                                                @if($visit->status == 'completed') bg-success
                                                @elseif($visit->status == 'scheduled') bg-warning
                                                @else bg-secondary @endif">
                                                @if($visit->status == 'completed') Terminé
                                                @elseif($visit->status == 'scheduled') Planifié
                                                @else En attente @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="feature-icon mx-auto mb-3" style="background: #6c757d;">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <h5 class="text-muted">Aucune consultation récente</h5>
                            <p class="text-muted">Votre historique de consultations apparaîtra ici</p>
                            <a href="{{ route('student.appointments.book') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-calendar-plus me-2"></i>Prendre un rendez-vous
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Rendez-vous à venir -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-clock me-2"></i>Prochains Rendez-vous
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $upcomingAppointments = Auth::user()->studentAppointments()
                                ->where('status', 'scheduled')
                                ->where('appointment_date', '>=', now())
                                ->orderBy('appointment_date')
                                ->take(3)
                                ->get();
                            @endphp
                            
                            @if($upcomingAppointments->count() > 0)
                                @foreach($upcomingAppointments as $appointment)
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                        <div>
                                            <strong>Dr. {{ $appointment->doctor->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('dddd D MMMM [à] HH:mm') }}
                                            </small>
                                        </div>
                                        <a href="{{ route('student.appointments') }}" class="btn btn-sm btn-outline-primary">
                                            Voir
                                        </a>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Aucun rendez-vous à venir
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Service médical étudiant</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stats-card, .quick-action');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>