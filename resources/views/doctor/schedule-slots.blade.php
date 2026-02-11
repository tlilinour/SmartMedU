<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Créneaux - SmartMedU</title>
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
        .schedule-section { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            margin-top: 40px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        .slot-card { 
            border-left: 4px solid #0d6efd; 
            background: white; 
            padding: 20px; 
            margin-bottom: 15px; 
            border-radius: 10px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .slot-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .slot-card.available { border-left-color: #198754; }
        .slot-card.booked { border-left-color: #ffc107; }
        .slot-card.passed { 
            border-left-color: #6c757d; 
            opacity: 0.7;
            background: #f8f9fa;
        }
        .btn-custom { 
            padding: 8px 16px; 
            font-size: 0.9rem; 
            border-radius: 6px; 
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-1px);
        }
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stats-card.total { background: linear-gradient(135deg, #0d6efd, #0dcaf0); }
        .stats-card.available { background: linear-gradient(135deg, #198754, #20c997); }
        .stats-card.booked { background: linear-gradient(135deg, #ffc107, #fd7e14); }
        .stats-card.week { background: linear-gradient(135deg, #6f42c1, #d63384); }
        .day-header {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            margin-bottom: 0;
        }
        .slot-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        .slot-actions {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .slot-card:hover .slot-actions {
            opacity: 1;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-calendar-alt me-2"></i>SmartMedU - Gestion des Créneaux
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
        <section class="schedule-section shadow-sm">
            <!-- En-tête avec bouton d'ajout -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 class="text-primary mb-2">
                        <i class="fas fa-calendar-plus me-2"></i>Mon Agenda Médical
                    </h1>
                    <p class="text-muted">Gérez vos créneaux de consultation</p>
                </div>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addSlotModal">
                    <i class="fas fa-plus me-2"></i>Ajouter un Créneau
                </button>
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

            <!-- Cartes de statistiques -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="stats-card total">
                        <h2>{{ $totalSlots }}</h2>
                        <p class="mb-0">Total Créneaux</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card available">
                        <h2>{{ $availableSlots }}</h2>
                        <p class="mb-0">Disponibles</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card booked">
                        <h2>{{ $bookedSlots }}</h2>
                        <p class="mb-0">Réservés</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card week">
                        <h2>{{ $thisWeekSlots }}</h2>
                        <p class="mb-0">Cette Semaine</p>
                    </div>
                </div>
            </div>

            <!-- Liste des créneaux groupés par date -->
            <div class="slots-container">
                @forelse($timeSlots->groupBy(function($slot) { 
                    return \Carbon\Carbon::parse($slot->start_time)->format('Y-m-d'); 
                }) as $date => $slots)
                
                    <div class="card mb-4">
                        <div class="day-header">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-day me-2"></i>
                                {{ \Carbon\Carbon::parse($date)->isoFormat('dddd D MMMM YYYY') }}
                                <span class="badge bg-light text-primary ms-2">{{ $slots->count() }} créneaux</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($slots as $slot)
                                    <div class="col-md-4 mb-3">
                                        <div class="slot-card {{ $slot->is_available ? 'available' : 'booked' }} {{ $slot->start_time < now() ? 'passed' : '' }}">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h6 class="mb-1">
                                                        <i class="fas fa-clock me-2"></i>
                                                        <strong>{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</strong>
                                                        - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                                    </h6>
                                                    <p class="text-muted small mb-1">
                                                        Durée : {{ $slot->duration }} minutes
                                                    </p>
                                                </div>
                                                <span class="slot-badge {{ $slot->is_available ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $slot->is_available ? 'Disponible' : 'Réservé' }}
                                                </span>
                                            </div>

                                            <!-- Informations de réservation -->
                                            @if(!$slot->is_available && $slot->appointment)
                                                <div class="booking-info mb-3 p-2 bg-light rounded">
                                                    <small class="text-dark">
                                                        <i class="fas fa-user me-1"></i>
                                                        <strong>Patient :</strong> {{ $slot->appointment->student->name }}
                                                    </small>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-stethoscope me-1"></i>
                                                        {{ Str::limit($slot->appointment->reason, 30) }}
                                                    </small>
                                                </div>
                                            @endif

                                            <!-- Actions -->
                                            <div class="slot-actions">
                                                @if($slot->start_time > now())
                                                    <div class="btn-group w-100">
                                                        @if($slot->is_available)
                                                            <button class="btn btn-outline-primary btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editSlotModal{{ $slot->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('doctor.schedule-slots.delete', $slot) }}" 
                                                                  method="POST" class="d-inline">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                        onclick="return confirm('Supprimer ce créneau ?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="btn btn-outline-warning btn-sm disabled">
                                                                <i class="fas fa-lock"></i> Réservé
                                                            </span>
                                                            <a href="{{ route('doctor.my-appointments') }}?filter=today" 
                                                               class="btn btn-outline-info btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @else
                                                    <small class="text-muted">
                                                        <i class="fas fa-history me-1"></i>
                                                        Créneau passé
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal édition créneau -->
                                    @if($slot->start_time > now())
                                    <div class="modal fade" id="editSlotModal{{ $slot->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-edit me-2"></i>Modifier le créneau
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('doctor.schedule-slots.update', $slot) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Date et heure de début</label>
                                                            <input type="datetime-local" class="form-control" 
                                                                   name="start_time" 
                                                                   value="{{ \Carbon\Carbon::parse($slot->start_time)->format('Y-m-d\TH:i') }}" 
                                                                   min="{{ now()->format('Y-m-d\TH:i') }}" 
                                                                   required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Durée (minutes)</label>
                                                            <select class="form-select" name="duration" required>
                                                                <option value="15" {{ $slot->duration == 15 ? 'selected' : '' }}>15 minutes</option>
                                                                <option value="30" {{ $slot->duration == 30 ? 'selected' : '' }}>30 minutes</option>
                                                                <option value="45" {{ $slot->duration == 45 ? 'selected' : '' }}>45 minutes</option>
                                                                <option value="60" {{ $slot->duration == 60 ? 'selected' : '' }}>60 minutes</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary">Modifier le créneau</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-plus fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">Aucun créneau programmé</h3>
                        <p class="text-muted mb-4">Vous n'avez pas encore créé de créneaux de consultation.</p>
                        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addSlotModal">
                            <i class="fas fa-plus me-2"></i>Créer votre premier créneau
                        </button>
                    </div>
                @endforelse
            </div>

            <!-- Conseils -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-lightbulb me-2"></i>Conseils pour optimiser votre agenda</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>Planifiez vos créneaux au moins 48h à l'avance</li>
                                    <li>Prévoyez des pauses entre les consultations</li>
                                    <li>Adaptez la durée selon le type de consultation</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>Les créneaux du matin sont souvent plus demandés</li>
                                    <li>Pensez à créer des créneaux récurrents</li>
                                    <li>Vérifiez régulièrement votre agenda</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal ajout créneau -->
    <div class="modal fade" id="addSlotModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Ajouter un Créneau
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('doctor.schedule-slots.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Date et heure de début</label>
                            <input type="datetime-local" class="form-control" name="start_time" 
                                   min="{{ now()->format('Y-m-d\TH:i') }}" 
                                   value="{{ now()->addHours(24)->format('Y-m-d\TH:00') }}" 
                                   required>
                            <div class="form-text">Le créneau doit être programmé au moins 2 heures à l'avance</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Durée de la consultation</label>
                            <select class="form-select" name="duration" required>
                                <option value="15">15 minutes</option>
                                <option value="30" selected>30 minutes</option>
                                <option value="45">45 minutes</option>
                                <option value="60">60 minutes</option>
                            </select>
                            <div class="form-text">Durée standard recommandée : 30 minutes</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter le créneau</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Service médical étudiant</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes de créneaux
        document.addEventListener('DOMContentLoaded', function() {
            const slotCards = document.querySelectorAll('.slot-card');
            slotCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.05}s`;
                card.style.opacity = '0';
                card.style.transform = 'scale(0.9)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1)';
                }, index * 50);
            });
        });

        // Validation du formulaire d'ajout
        document.getElementById('addSlotForm')?.addEventListener('submit', function(e) {
            const startTime = new Date(this.start_time.value);
            const now = new Date();
            const minTime = new Date(now.getTime() + 2 * 60 * 60 * 1000); // 2 heures minimum
            
            if (startTime < minTime) {
                e.preventDefault();
                alert('Les créneaux doivent être programmés au moins 2 heures à l\'avance.');
            }
        });
    </script>
</body>
</html>