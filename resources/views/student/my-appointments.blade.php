<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Rendez-vous - SmartMedU</title>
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
        .appointments-section { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            margin-top: 40px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        .appointment-card { 
            border-left: 5px solid #0d6efd; 
            background: white; 
            padding: 25px; 
            margin-bottom: 20px; 
            border-radius: 10px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .appointment-card.scheduled { border-left-color: #ffc107; }
        .appointment-card.completed { border-left-color: #198754; }
        .appointment-card.cancelled { border-left-color: #dc3545; }
        .doctor-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .btn-custom { 
            padding: 8px 16px; 
            font-size: 0.9rem; 
            border-radius: 6px; 
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        .action-buttons {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .appointment-card:hover .action-buttons {
            opacity: 1;
        }
        .appointment-meta {
            color: #6c757d;
            font-size: 0.875rem;
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-calendar-alt me-2"></i>SmartMedU - Mes Rendez-vous
        </h3>
        <nav class="me-3">
            <a href="{{ route('student.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('student.appointments.book') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-calendar-plus me-1"></i>Prendre RDV
            </a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-primary fw-bold">
                    <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                </button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="appointments-section shadow-sm">
            <!-- En-tête avec statistiques -->
            <div class="row mb-5">
                <div class="col-md-8">
                    <h1 class="text-primary mb-2">
                        <i class="fas fa-calendar-check me-2"></i>Mes Rendez-vous
                    </h1>
                    <p class="text-muted">Gérez vos consultations médicales programmées</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('student.appointments.book') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Nouveau Rendez-vous
                    </a>
                </div>
            </div>

            <!-- Messages d'alerte -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Succès !</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Erreur !</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filtres et statistiques -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="btn-group" role="group">
                        <a href="{{ route('student.appointments') }}?filter=all" 
                           class="btn btn-outline-primary {{ !request('filter') || request('filter') == 'all' ? 'active' : '' }}">
                            <i class="fas fa-list me-1"></i>Tous
                        </a>
                        <a href="{{ route('student.appointments') }}?filter=upcoming" 
                           class="btn btn-outline-warning {{ request('filter') == 'upcoming' ? 'active' : '' }}">
                            <i class="fas fa-clock me-1"></i>À venir
                        </a>
                        <a href="{{ route('student.appointments') }}?filter=completed" 
                           class="btn btn-outline-success {{ request('filter') == 'completed' ? 'active' : '' }}">
                            <i class="fas fa-check me-1"></i>Terminés
                        </a>
                        <a href="{{ route('student.appointments') }}?filter=cancelled" 
                           class="btn btn-outline-danger {{ request('filter') == 'cancelled' ? 'active' : '' }}">
                            <i class="fas fa-times me-1"></i>Annulés
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted">
                        <i class="fas fa-filter me-1"></i>
                        {{ $appointments->total() }} rendez-vous trouvés
                    </div>
                </div>
            </div>

            <!-- Cartes de statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center border-0 bg-primary text-white">
                        <div class="card-body py-3">
                            <h4 class="mb-1">{{ $appointments->where('status', 'scheduled')->count() }}</h4>
                            <small>Planifiés</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-0 bg-success text-white">
                        <div class="card-body py-3">
                            <h4 class="mb-1">{{ $appointments->where('status', 'completed')->count() }}</h4>
                            <small>Terminés</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-0 bg-warning text-dark">
                        <div class="card-body py-3">
                            <h4 class="mb-1">{{ $appointments->where('status', 'scheduled')->where('appointment_date', '>=', now())->count() }}</h4>
                            <small>À venir</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-0 bg-danger text-white">
                        <div class="card-body py-3">
                            <h4 class="mb-1">{{ $appointments->where('status', 'cancelled')->count() }}</h4>
                            <small>Annulés</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des rendez-vous -->
            <div class="appointments-list">
                @forelse($appointments as $appointment)
                    <div class="appointment-card {{ $appointment->status }}">
                        <div class="row align-items-center">
                            <!-- Informations médecin -->
                            <div class="col-md-1 text-center">
                                <div class="doctor-avatar">
                                    {{ substr($appointment->doctor->name, 0, 1) }}
                                </div>
                            </div>
                            
                            <div class="col-md-7">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="text-dark mb-0 me-3">Dr. {{ $appointment->doctor->name }}</h5>
                                    <span class="status-badge 
                                        @if($appointment->status == 'scheduled') bg-warning text-dark
                                        @elseif($appointment->status == 'completed') bg-success
                                        @else bg-danger @endif">
                                        @if($appointment->status == 'scheduled') 
                                            <i class="fas fa-clock me-1"></i>Planifié
                                        @elseif($appointment->status == 'completed') 
                                            <i class="fas fa-check me-1"></i>Terminé
                                        @else 
                                            <i class="fas fa-times me-1"></i>Annulé
                                        @endif
                                    </span>
                                </div>
                                
                                <p class="appointment-meta mb-2">
                                    <i class="fas fa-calendar me-2"></i>
                                    <strong>Date :</strong> 
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('dddd D MMMM YYYY [à] HH:mm') }}
                                </p>
                                
                                <p class="mb-2">
                                    <strong><i class="fas fa-stethoscope me-2"></i>Motif :</strong> 
                                    {{ $appointment->reason }}
                                </p>
                                
                                @if($appointment->doctor->specialty)
                                    <p class="appointment-meta mb-0">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        <strong>Spécialité :</strong> {{ $appointment->doctor->specialty }}
                                    </p>
                                @endif

                                <!-- Informations supplémentaires pour les RDV passés -->
                                @if($appointment->status == 'completed' && $appointment->diagnosis)
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-file-medical me-2"></i>Compte-rendu de consultation
                                        </h6>
                                        <p class="mb-1"><strong>Diagnostic :</strong> {{ Str::limit($appointment->diagnosis, 100) }}</p>
                                        @if($appointment->prescription)
                                            <p class="mb-0"><strong>Prescription :</strong> {{ Str::limit($appointment->prescription, 100) }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="action-buttons">
                                    <div class="d-grid gap-2">
                                        <!-- Actions pour RDV planifiés -->
                                        @if($appointment->status == 'scheduled')
                                            @if($appointment->appointment_date > now())
                                                <button class="btn btn-outline-warning btn-custom" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal{{ $appointment->id }}">
                                                    <i class="fas fa-edit me-2"></i>Modifier le motif
                                                </button>
                                                
                                                <form action="{{ route('student.appointments.cancel', $appointment) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-custom w-100"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')">
                                                        <i class="fas fa-times me-2"></i>Annuler le RDV
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <div class="alert alert-info mt-2 p-2 small">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Présentez-vous 10 minutes avant l'heure du rendez-vous
                                            </div>
                                        @endif

                                        <!-- Actions pour RDV terminés -->
                                        @if($appointment->status == 'completed')
                                            <a href="{{ route('student.medical-reports.show', $appointment) }}" 
                                               class="btn btn-outline-info btn-custom">
                                                <i class="fas fa-file-medical me-2"></i>Voir le compte-rendu
                                            </a>
                                            
                                            <a href="{{ route('student.messages.create') }}?to={{ $appointment->doctor->id }}" 
                                               class="btn btn-outline-primary btn-custom">
                                                <i class="fas fa-envelope me-2"></i>Contacter le médecin
                                            </a>
                                        @endif

                                        <!-- Information pour RDV annulés -->
                                        @if($appointment->status == 'cancelled')
                                            <div class="alert alert-warning p-2 small">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                Ce rendez-vous a été annulé
                                            </div>
                                            <a href="{{ route('student.appointments.book') }}" 
                                               class="btn btn-primary btn-custom">
                                                <i class="fas fa-calendar-plus me-2"></i>Prendre un nouveau RDV
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal modification du motif -->
                    @if($appointment->status == 'scheduled' && $appointment->appointment_date > now())
                    <div class="modal fade" id="editModal{{ $appointment->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-edit me-2"></i>Modifier le motif
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('student.appointments.update', $appointment) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nouveau motif de consultation</label>
                                            <textarea class="form-control" name="reason" rows="4" required>{{ $appointment->reason }}</textarea>
                                            <div class="form-text">
                                                Décrivez le motif de votre consultation pour aider le médecin à préparer la consultation.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">Aucun rendez-vous trouvé</h3>
                        <p class="text-muted mb-4">
                            @if(request('filter') == 'upcoming')
                                Vous n'avez pas de rendez-vous à venir.
                            @elseif(request('filter') == 'completed')
                                Vous n'avez pas de consultations terminées.
                            @elseif(request('filter') == 'cancelled')
                                Vous n'avez pas de rendez-vous annulés.
                            @else
                                Vous n'avez pas encore de rendez-vous programmés.
                            @endif
                        </p>
                        <a href="{{ route('student.appointments.book') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-calendar-plus me-2"></i>Prendre votre premier rendez-vous
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($appointments->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    <nav aria-label="Pagination">
                        <ul class="pagination">
                            {{ $appointments->links() }}
                        </ul>
                    </nav>
                </div>
            @endif
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Service médical étudiant</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes de rendez-vous
        document.addEventListener('DOMContentLoaded', function() {
            const appointmentCards = document.querySelectorAll('.appointment-card');
            appointmentCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.opacity = '0';
                card.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateX(0)';
                }, index * 100);
            });
        });

        // Confirmation pour l'annulation
        function confirmCancellation() {
            return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ? Cette action est irréversible.');
        }
    </script>
</body>
</html>