<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prendre Rendez-vous - SmartMedU</title>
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
        .booking-section { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            margin-top: 40px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        .doctor-card { 
            border: 1px solid #e9ecef; 
            border-radius: 10px; 
            padding: 25px; 
            margin-bottom: 25px; 
            transition: all 0.3s ease; 
            background: white;
        }
        .doctor-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15); 
            border-color: #0d6efd;
        }
        .doctor-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            margin-right: 20px;
        }
        .slot-badge {
            background: #198754;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin: 5px;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }
        .specialty-badge {
            background: #6f42c1;
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
        }
        .slot-time {
            background: #e7f1ff;
            border: 2px solid #0d6efd;
            border-radius: 8px;
            padding: 10px 15px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .slot-time:hover {
            background: #0d6efd;
            color: white;
        }
        .slot-time.selected {
            background: #198754;
            border-color: #198754;
            color: white;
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
            <i class="fas fa-calendar-plus me-2"></i>SmartMedU - Prendre Rendez-vous
        </h3>
        <nav class="me-3">
            <a href="{{ route('student.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('student.appointments') }}" class="text-white me-3 text-decoration-none fw-bold">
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
        <section class="booking-section shadow-sm">
            <div class="text-center mb-5">
                <h1 class="text-primary mb-3">
                    <i class="fas fa-calendar-plus me-2"></i>Prendre un Rendez-vous Médical
                </h1>
                <p class="text-muted lead">Choisissez un médecin et un créneau disponible pour votre consultation</p>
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

            <!-- Liste des médecins disponibles -->
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-4 border-bottom pb-2">
                        <i class="fas fa-user-md me-2 text-primary"></i>Médecins Disponibles
                        <span class="badge bg-primary ms-2">{{ $doctors->count() }}</span>
                    </h3>
                    
                    @forelse($doctors as $doctor)
                        <div class="doctor-card">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <div class="doctor-avatar">
                                        {{ substr($doctor->name, 0, 1) }}
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h4 class="text-primary mb-2">Dr. {{ $doctor->name }}</h4>
                                    
                                    @if($doctor->specialty)
                                        <span class="specialty-badge mb-2">
                                            <i class="fas fa-stethoscope me-1"></i>{{ $doctor->specialty }}
                                        </span>
                                    @endif
                                    
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        {{ $doctor->description ?? 'Médecin expérimenté' }}
                                    </p>
                                    
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        <span class="slot-badge">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $doctor->available_slots_count ?? $doctor->availableSlots->count() }} créneaux
                                        </span>
                                        <span class="badge bg-info">
                                            <i class="fas fa-star me-1"></i>4.5/5
                                        </span>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Disponible
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 text-end">
                                    <button class="btn btn-primary-custom btn-lg" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#bookingModal{{ $doctor->id }}">
                                        <i class="fas fa-calendar-check me-2"></i>Choisir un Créneau
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal de réservation -->
                        <div class="modal fade" id="bookingModal{{ $doctor->id }}" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-calendar-plus me-2"></i>
                                            Prendre RDV avec Dr. {{ $doctor->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('student.appointments.store') }}" method="POST" id="bookingForm{{ $doctor->id }}">
                                            @csrf
                                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                            
                                            <!-- Informations médecin -->
                                            <div class="alert alert-info">
                                                <div class="d-flex align-items-center">
                                                    <div class="doctor-avatar me-3">
                                                        {{ substr($doctor->name, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <strong>Dr. {{ $doctor->name }}</strong>
                                                        @if($doctor->specialty)
                                                            <br><span class="text-muted">{{ $doctor->specialty }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Motif de consultation -->
                                            <div class="mb-4">
                                                <label for="reason{{ $doctor->id }}" class="form-label fw-bold">
                                                    <i class="fas fa-stethoscope me-2"></i>Motif de la consultation
                                                </label>
                                                <textarea class="form-control" name="reason" id="reason{{ $doctor->id }}" 
                                                          rows="3" placeholder="Décrivez brièvement le motif de votre consultation..." 
                                                          required></textarea>
                                                <div class="form-text">Ex: Consultation de routine, problème spécifique, suivi médical...</div>
                                            </div>

                                            <!-- Sélection du créneau -->
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">
                                                    <i class="fas fa-clock me-2"></i>Choisir un créneau disponible
                                                </label>
                                                
                                                @php
                                                    $availableSlots = $doctor->availableSlots ?? $doctor->availableSlots();
                                                    $groupedSlots = $availableSlots->groupBy(function($slot) {
                                                        return \Carbon\Carbon::parse($slot->start_time)->format('Y-m-d');
                                                    });
                                                @endphp
                                                
                                                @if($availableSlots->count() > 0)
                                                    <div class="slots-container">
                                                        @foreach($groupedSlots as $date => $slots)
                                                            <div class="card mb-3">
                                                                <div class="card-header bg-light">
                                                                    <strong>
                                                                        <i class="fas fa-calendar-day me-2"></i>
                                                                        {{ \Carbon\Carbon::parse($date)->isoFormat('dddd D MMMM YYYY') }}
                                                                    </strong>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        @foreach($slots as $slot)
                                                                            <div class="col-md-4 mb-2">
                                                                                <div class="slot-time" 
                                                                                     onclick="selectSlot({{ $slot->id }}, {{ $doctor->id }})"
                                                                                     id="slot-{{ $slot->id }}">
                                                                                    <input type="radio" name="slot_id" value="{{ $slot->id }}" 
                                                                                           id="slot{{ $slot->id }}" class="d-none" required>
                                                                                    <div class="text-center">
                                                                                        <strong>{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</strong>
                                                                                        <br>
                                                                                        <small class="text-muted">{{ $slot->duration }} min</small>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="alert alert-warning text-center">
                                                        <i class="fas fa-calendar-times fa-2x mb-3"></i>
                                                        <h5>Aucun créneau disponible</h5>
                                                        <p class="mb-0">Ce médecin n'a pas de créneaux disponibles pour le moment.</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-2"></i>Annuler
                                                </button>
                                                @if($availableSlots->count() > 0)
                                                    <button type="submit" class="btn btn-primary-custom">
                                                        <i class="fas fa-calendar-check me-2"></i>Confirmer le RDV
                                                    </button>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-user-md fa-4x text-muted mb-4"></i>
                            <h3 class="text-muted">Aucun médecin disponible</h3>
                            <p class="text-muted mb-4">Aucun médecin n'est actuellement disponible pour prendre des rendez-vous.</p>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Informations importantes -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Informations importantes</h5>
                        <ul class="mb-0">
                            <li>Les rendez-vous doivent être confirmés au moins 2 heures à l'avance</li>
                            <li>En cas d'empêchement, merci d'annuler votre rendez-vous</li>
                            <li>Présentez-vous 10 minutes avant l'heure du rendez-vous</li>
                            <li>N'oubliez pas votre carte d'étudiant et votre mutuelle</li>
                        </ul>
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
        // Sélection d'un créneau
        function selectSlot(slotId, doctorId) {
            // Désélectionner tous les créneaux de ce médecin
            document.querySelectorAll(`#bookingModal${doctorId} .slot-time`).forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Sélectionner le créneau choisi
            const selectedSlot = document.getElementById(`slot-${slotId}`);
            selectedSlot.classList.add('selected');
            
            // Cocher le radio button correspondant
            const radio = document.getElementById(`slot${slotId}`);
            radio.checked = true;
        }

        // Validation du formulaire
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form[id^="bookingForm"]');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const reason = form.querySelector('textarea[name="reason"]').value.trim();
                    const slot = form.querySelector('input[name="slot_id"]:checked');
                    
                    if (!reason) {
                        e.preventDefault();
                        alert('Veuillez décrire le motif de votre consultation.');
                        return;
                    }
                    
                    if (!slot) {
                        e.preventDefault();
                        alert('Veuillez sélectionner un créneau horaire.');
                        return;
                    }
                });
            });
        });

        // Animation des cartes médecin
        document.addEventListener('DOMContentLoaded', function() {
            const doctorCards = document.querySelectorAll('.doctor-card');
            doctorCards.forEach((card, index) => {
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