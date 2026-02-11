<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Plannings - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header {
            background-color: #dc3545;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .management-section {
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
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .slot-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .slot-card.available { border-left-color: #198754; }
        .slot-card.booked { border-left-color: #dc3545; }
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-custom {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-1px);
        }
        footer {
            background: #dc3545;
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
            <i class="fas fa-calendar-alt me-2"></i>SmartMedU - Gestion des Plannings
        </h3>
        <nav class="me-3">
            <a href="{{ route('admin.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <!-- CORRECTION : admin.users au lieu de admin.users-management -->
            <a href="{{ route('admin.users') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-users me-1"></i>Utilisateurs
            </a>
            <a href="{{ route('admin.supervision') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-chart-line me-1"></i>Supervision
            </a>
            <a href="{{ route('admin.schedule-management') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-calendar me-1"></i>Plannings
            </a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-danger fw-bold">
                    <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                </button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="management-section shadow-sm">
            <!-- En-tête -->
            <div class="row mb-5">
                <div class="col-md-8">
                    <h1 class="text-primary mb-2">
                        <i class="fas fa-calendar-alt me-2"></i>Gestion des Plannings
                    </h1>
                    <p class="text-muted">Supervision et gestion des créneaux des médecins</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Retour
                        </a>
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

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Information :</strong> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Cartes de statistiques -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                        <h2>{{ $totalSlots }}</h2>
                        <p class="mb-0">Total Créneaux</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #198754, #20c997);">
                        <h2>{{ $availableSlots }}</h2>
                        <p class="mb-0">Disponibles</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #dc3545, #fd7e14);">
                        <h2>{{ $bookedSlots }}</h2>
                        <p class="mb-0">Réservés</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #6f42c1, #d63384);">
                        <h2>{{ $thisWeekSlots }}</h2>
                        <p class="mb-0">Cette Semaine</p>
                    </div>
                </div>
            </div>

            <!-- Créneaux d'aujourd'hui -->
            @if($todaySlots->count() > 0)
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Créneaux d'Aujourd'hui ({{ $todaySlots->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($todaySlots as $slot)
                        <div class="col-md-6 mb-3">
                            <div class="slot-card {{ $slot->is_available ? 'available' : 'booked' }}">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-2">
                                            <i class="fas fa-user-md me-2"></i>Dr. {{ $slot->doctor->name }}
                                        </h6>
                                        <p class="mb-1">
                                            <i class="fas fa-clock me-2"></i>
                                            {{ $slot->start_time->format('H:i') }} - {{ $slot->end_time->format('H:i') }}
                                        </p>
                                        <p class="mb-1">
                                            <i class="fas fa-calendar me-2"></i>
                                            {{ $slot->start_time->format('d/m/Y') }}
                                        </p>
                                        @if(!$slot->is_available && $slot->appointment)
                                        <p class="mb-0">
                                            <i class="fas fa-user me-2"></i>
                                            Étudiant : {{ $slot->appointment->student->name }}
                                        </p>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge {{ $slot->is_available ? 'bg-success' : 'bg-danger' }} mb-2">
                                            {{ $slot->is_available ? 'Disponible' : 'Réservé' }}
                                        </span>
                                        <br>
                                        @if(!$slot->is_available)
                                        <form action="{{ route('admin.schedule-management.update') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit" class="btn btn-danger btn-custom"
                                                    onclick="return confirm('Annuler ce rendez-vous ?')">
                                                <i class="fas fa-times me-1"></i>Annuler
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Tous les créneaux -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Tous les Créneaux
                    </h5>
                </div>
                <div class="card-body">
                    @if($allSlots->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Médecin</th>
                                        <th>Date et Heure</th>
                                        <th>Durée</th>
                                        <th>Statut</th>
                                        <th>Étudiant</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allSlots as $slot)
                                    <tr>
                                        <td>
                                            <strong>Dr. {{ $slot->doctor->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $slot->doctor->specialty ?? 'Généraliste' }}</small>
                                        </td>
                                        <td>
                                            {{ $slot->start_time->format('d/m/Y H:i') }}
                                            <br>
                                            <small>à {{ $slot->end_time->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            {{ $slot->start_time->diffInMinutes($slot->end_time) }} min
                                        </td>
                                        <td>
                                            <span class="badge {{ $slot->is_available ? 'bg-success' : 'bg-danger' }}">
                                                {{ $slot->is_available ? 'Disponible' : 'Réservé' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(!$slot->is_available && $slot->appointment)
                                                {{ $slot->appointment->student->name }}
                                                <br>
                                                <small class="text-muted">{{ $slot->appointment->reason }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                @if(!$slot->is_available)
                                                <form action="{{ route('admin.schedule-management.update') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                                                    <input type="hidden" name="action" value="cancel">
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Annuler ce rendez-vous ? L\\'étudiant sera notifié.')">
                                                        <i class="fas fa-times me-1"></i>Annuler
                                                    </button>
                                                </form>
                                                @endif
                                                <form action="{{ route('admin.schedule-management.update') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                                                    <input type="hidden" name="action" value="cancel">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                            onclick="return confirm('Supprimer ce créneau ?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($allSlots->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Affichage de {{ $allSlots->firstItem() }} à {{ $allSlots->lastItem() }} sur {{ $allSlots->total() }} créneaux
                            </div>
                            <nav aria-label="Pagination">
                                <ul class="pagination">
                                    {{ $allSlots->links() }}
                                </ul>
                            </nav>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucun créneau trouvé</h4>
                            <p class="text-muted">Aucun médecin n'a encore créé de créneaux de consultation.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations importantes -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Informations Importantes</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>L'annulation d'un rendez-vous notifie automatiquement l'étudiant</li>
                                    <li>Les créneaux supprimés sont définitivement effacés</li>
                                    <li>Vérifiez les impacts avant toute modification</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>Contactez le médecin en cas de problème récurrent</li>
                                    <li>Conservez un historique des modifications importantes</li>
                                    <li>Respectez les délais d'annulation</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Gestion médicale</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes de créneaux
        document.addEventListener('DOMContentLoaded', function() {
            const slotCards = document.querySelectorAll('.slot-card');
            slotCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.05}s`;
                card.style.opacity = '0';
                card.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateX(0)';
                }, index * 50);
            });
        });

        // Confirmation pour les actions critiques
        function confirmAction(action, details) {
            const messages = {
                'cancel': `Êtes-vous sûr de vouloir annuler ce rendez-vous ? L'étudiant sera notifié.`,
                'delete': `Supprimer définitivement ce créneau ? Cette action est irréversible !`
            };
            
            return confirm(messages[action] || 'Confirmer cette action ?');
        }

        // Auto-refresh pour les créneaux d'aujourd'hui
        setTimeout(() => {
            window.location.reload();
        }, 300000); // Refresh toutes les 5 minutes
    </script>
</body>
</html>