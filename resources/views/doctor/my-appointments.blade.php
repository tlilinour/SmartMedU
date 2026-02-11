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
        .patient-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #198754, #20c997);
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
        .patient-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .consultation-notes {
            background: #e7f3ff;
            border-left: 4px solid #0d6efd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        .action-buttons {
            opacity: 1;
        }
        .urgency-badge {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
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
            <i class="fas fa-list-alt me-2"></i>SmartMedU - Mes Rendez-vous Patients
        </h3>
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
                        <i class="fas fa-user-md me-2"></i>Mes Consultations
                    </h1>
                    <p class="text-muted">Gérez vos rendez-vous avec les patients</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted">
                        <i class="fas fa-calendar-day me-2"></i>
                        {{ now()->isoFormat('dddd D MMMM YYYY') }}
                    </div>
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
                        <a href="{{ route('doctor.my-appointments') }}?filter=all" 
                           class="btn btn-outline-primary {{ !request('filter') || request('filter') == 'all' ? 'active' : '' }}">
                            <i class="fas fa-list me-1"></i>Tous ({{ $allAppointments->count() }})
                        </a>
                        <a href="{{ route('doctor.my-appointments') }}?filter=today" 
                           class="btn btn-outline-warning {{ request('filter') == 'today' ? 'active' : '' }}">
                            <i class="fas fa-sun me-1"></i>Aujourd'hui ({{ $todayAppointments->count() }})
                        </a>
                        <a href="{{ route('doctor.my-appointments') }}?filter=upcoming" 
                           class="btn btn-outline-info {{ request('filter') == 'upcoming' ? 'active' : '' }}">
                            <i class="fas fa-clock me-1"></i>À venir ({{ $upcomingAppointments->count() }})
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted">
                        <i class="fas fa-users me-1"></i>
                        {{ $appointments->total() }} rendez-vous au total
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
                            <h4 class="mb-1">{{ $todayAppointments->count() }}</h4>
                            <small>Aujourd'hui</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-0 bg-info text-white">
                        <div class="card-body py-3">
                            <h4 class="mb-1">{{ $upcomingAppointments->count() }}</h4>
                            <small>À venir</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des rendez-vous -->
            <div class="appointments-list">
                @forelse($appointments as $appointment)
                    <div class="appointment-card {{ $appointment->status }}">
                        <div class="row">
                            <!-- Informations patient -->
                            <div class="col-md-1 text-center">
                                <div class="patient-avatar">
                                    {{ substr($appointment->student->name, 0, 1) }}
                                </div>
                            </div>
                            
                            <div class="col-md-7">
                                <!-- En-tête patient -->
                                <div class="patient-info">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="text-dark mb-2">{{ $appointment->student->name }}</h5>
                                            <p class="text-muted mb-1">
                                                <i class="fas fa-envelope me-2"></i>{{ $appointment->student->email }}
                                            </p>
                                            @if($appointment->student->phone)
                                                <p class="text-muted mb-0">
                                                    <i class="fas fa-phone me-2"></i>{{ $appointment->student->phone }}
                                                </p>
                                            @endif
                                        </div>
                                        <span class="status-badge 
                                            @if($appointment->status == 'scheduled') bg-warning text-dark
                                            @elseif($appointment->status == 'completed') bg-success
                                            @else bg-danger @endif fs-6">
                                            @if($appointment->status == 'scheduled') 
                                                <i class="fas fa-clock me-1"></i>Planifié
                                            @elseif($appointment->status == 'completed') 
                                                <i class="fas fa-check me-1"></i>Terminé
                                            @else 
                                                <i class="fas fa-times me-1"></i>Annulé
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Détails du rendez-vous -->
                                <div class="mt-3">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar me-2"></i>Date :</strong>
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('dddd D MMMM YYYY [à] HH:mm') }}
                                    </p>
                                    <p class="mb-2">
                                        <strong><i class="fas fa-stethoscope me-2"></i>Motif :</strong>
                                        {{ $appointment->reason }}
                                    </p>
                                    
                                    <!-- Informations consultation terminée -->
                                    @if($appointment->status == 'completed')
                                        @if($appointment->diagnosis)
                                            <div class="consultation-notes">
                                                <h6 class="text-primary mb-2">
                                                    <i class="fas fa-file-medical me-2"></i>Compte-rendu
                                                </h6>
                                                <p class="mb-2"><strong>Diagnostic :</strong> {{ $appointment->diagnosis }}</p>
                                                @if($appointment->prescription)
                                                    <p class="mb-2"><strong>Prescription :</strong> {{ $appointment->prescription }}</p>
                                                @endif
                                                @if($appointment->notes)
                                                    <p class="mb-0"><strong>Notes :</strong> {{ $appointment->notes }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    @endif

                                    <!-- Badge urgence pour certains motifs -->
                                    @php
                                        $reasonLower = strtolower($appointment->reason);
                                        $urgentKeywords = ['urgence', 'urgent', 'douleur', 'fièvre', 'saignement', 'douloureux', 'aigu', 'forte'];
                                        $isUrgent = false;
                                        foreach ($urgentKeywords as $keyword) {
                                            if (str_contains($reasonLower, $keyword)) {
                                                $isUrgent = true;
                                                break;
                                            }
                                        }
                                    @endphp
                                    
                                    @if($isUrgent)
                                        <div class="mt-2">
                                            <span class="badge bg-danger urgency-badge">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Attention recommandée
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="action-buttons">
                                    <div class="d-flex flex-column gap-2 h-100">
                                        <!-- Actions pour RDV planifiés -->
                                        @if($appointment->status == 'scheduled')
                                            @if($appointment->appointment_date > now())
                                                <button class="btn btn-success btn-custom" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#completeModal{{ $appointment->id }}">
                                                    <i class="fas fa-check me-2"></i>Marquer terminé
                                                </button>
                                                
                                                <button class="btn btn-warning btn-custom" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal{{ $appointment->id }}">
                                                    <i class="fas fa-edit me-2"></i>Modifier
                                                </button>
                                                
                                                <form action="{{ route('doctor.appointments.update-status', $appointment) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-danger btn-custom w-100"
                                                            onclick="return confirm('Annuler ce rendez-vous ? Le patient sera notifié.')">
                                                        <i class="fas fa-times me-2"></i>Annuler
                                                    </button>
                                                </form>
                                            @else
                                                <div class="alert alert-warning p-2 small">
                                                    <i class="fas fa-exclamation-circle me-1"></i>
                                                    Consultation en attente de compte-rendu
                                                </div>
                                                <button class="btn btn-success btn-custom" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#completeModal{{ $appointment->id }}">
                                                    <i class="fas fa-file-medical me-2"></i>Rédiger compte-rendu
                                                </button>
                                            @endif
                                        @endif

                                        <!-- Actions pour RDV terminés -->
                                        @if($appointment->status == 'completed')
                                            <a href="{{ route('doctor.medical-reports.create', $appointment) }}" 
                                               class="btn btn-info btn-custom">
                                                <i class="fas fa-edit me-2"></i>Modifier compte-rendu
                                            </a>
                                            
                                            <a href="{{ route('doctor.messages.create') }}?to={{ $appointment->student->id }}" 
                                               class="btn btn-primary btn-custom">
                                                <i class="fas fa-envelope me-2"></i>Contacter le patient
                                            </a>

                                            <a href="{{ route('doctor.medical-reports.generate-pdf', $appointment) }}" 
                                               class="btn btn-outline-secondary btn-custom">
                                                <i class="fas fa-download me-2"></i>PDF
                                            </a>
                                        @endif

                                        <!-- Lien vers les créneaux -->
                                        <a href="{{ route('doctor.schedule-slots') }}" 
                                           class="btn btn-outline-primary btn-custom mt-auto">
                                            <i class="fas fa-clock me-2"></i>Voir mes créneaux
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal marquer comme terminé -->
                    @if($appointment->status == 'scheduled')
                    <div class="modal fade" id="completeModal{{ $appointment->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-check me-2"></i>Terminer la consultation
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('doctor.appointments.update-status', $appointment) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <div class="modal-body">
                                        <!-- Informations patient -->
                                        <div class="alert alert-info mb-4">
                                            <h6 class="mb-2">Patient : {{ $appointment->student->name }}</h6>
                                            <p class="mb-1">Motif : {{ $appointment->reason }}</p>
                                            <p class="mb-0">Date : {{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('DD/MM/YYYY HH:mm') }}</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Diagnostic</label>
                                            <textarea class="form-control" name="diagnosis" rows="3" 
                                                      placeholder="Diagnostic établi suite à la consultation..." required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Prescription</label>
                                            <textarea class="form-control" name="prescription" rows="3" 
                                                      placeholder="Traitement prescrit, médicaments, conseils..."></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Notes supplémentaires</label>
                                            <textarea class="form-control" name="notes" rows="2" 
                                                      placeholder="Observations, recommandations de suivi..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-success">Terminer la consultation</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal modification -->
                    <div class="modal fade" id="editModal{{ $appointment->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-edit me-2"></i>Modifier le rendez-vous
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('doctor.consultations.update', $appointment) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Date et heure</label>
                                            <input type="datetime-local" class="form-control" 
                                                   name="appointment_date" 
                                                   value="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i') }}" 
                                                   required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Motif</label>
                                            <textarea class="form-control" name="reason" rows="3" required>{{ $appointment->reason }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Modifier</button>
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
                            @if(request('filter') == 'today')
                                Vous n'avez pas de rendez-vous aujourd'hui.
                            @elseif(request('filter') == 'upcoming')
                                Vous n'avez pas de rendez-vous à venir.
                            @else
                                Vous n'avez pas encore de rendez-vous programmés.
                            @endif
                        </p>
                        <a href="{{ route('doctor.schedule-slots') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Créer des créneaux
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
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Auto-sélection des champs dans les modaux
        document.addEventListener('shown.bs.modal', function (event) {
            const modal = event.target;
            const textarea = modal.querySelector('textarea');
            if (textarea) {
                textarea.focus();
            }
        });
    </script>
</body>
</html>