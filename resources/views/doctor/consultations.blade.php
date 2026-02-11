<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultations - SmartMedU</title>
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
        .consultation-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }
        .consultation-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .consultation-card.scheduled { border-left-color: #ffc107; }
        .consultation-card.completed { border-left-color: #198754; }
        .consultation-card.cancelled { border-left-color: #dc3545; }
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
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .status-scheduled { background: #fff3cd; color: #856404; }
        .status-completed { background: #d1edff; color: #0d6efd; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state-icon {
            font-size: 4rem;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .consultation-meta {
            color: #6c757d;
            font-size: 0.875rem;
        }
        .action-buttons {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .consultation-card:hover .action-buttons {
            opacity: 1;
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .consultation-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Espace Médecin</h3>
        <nav class="me-3">
            <a href="{{ route('doctor.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('doctor.messages') }}" class="text-white me-3 text-decoration-none fw-bold">Messagerie</a>
            <a href="{{ route('doctor.consultations') }}" class="text-white me-3 text-decoration-none fw-bold">Consultations</a>
            <a href="{{ route('doctor.medical-reports') }}" class="text-white me-3 text-decoration-none fw-bold">Rapports</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-primary fw-bold">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="dashboard-section shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="text-center mb-0">Mes Consultations</h1>
                <div class="text-muted">
                    <i class="fas fa-calendar-alt me-2"></i>
                    {{ now()->format('d/m/Y') }}
                </div>
            </div>

            <!-- Messages de statut -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques -->
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="text-warning">{{ $consultations->where('status', 'scheduled')->count() }}</h3>
                            <p class="text-muted mb-0">Planifiées</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="text-success">{{ $consultations->where('status', 'completed')->count() }}</h3>
                            <p class="text-muted mb-0">Terminées</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="text-danger">{{ $consultations->where('status', 'cancelled')->count() }}</h3>
                            <p class="text-muted mb-0">Annulées</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des consultations -->
            <div class="consultations-list">
                @forelse($consultations as $consultation)
                    <div class="consultation-card {{ $consultation->status }}">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="text-dark mb-0 me-3">{{ $consultation->student->name }}</h5>
                                    <span class="status-badge status-{{ $consultation->status }}">
                                        @if($consultation->status === 'scheduled')
                                            <i class="fas fa-clock me-1"></i>Planifiée
                                        @elseif($consultation->status === 'completed')
                                            <i class="fas fa-check me-1"></i>Terminée
                                        @else
                                            <i class="fas fa-times me-1"></i>Annulée
                                        @endif
                                    </span>
                                </div>
                                
                                <p class="consultation-meta mb-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }}
                                    à {{ $consultation->consultation_time }}
                                </p>
                                
                                @if($consultation->reason)
                                    <p class="mb-2"><strong>Motif :</strong> {{ $consultation->reason }}</p>
                                @endif
                                
                                @if($consultation->diagnosis)
                                    <p class="mb-2"><strong>Diagnostic :</strong> {{ Str::limit($consultation->diagnosis, 100) }}</p>
                                @endif
                                
                                <div class="consultation-meta">
                                    <i class="fas fa-user me-1"></i>
                                    Étudiant - {{ $consultation->student->email }}
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-end">
                                <div class="action-buttons">
                                    <a href="{{ route('doctor.consultations.show', $consultation) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>Détails
                                    </a>
                                    @if($consultation->status === 'scheduled')
                                        <a href="{{ route('doctor.consultations.show', $consultation) }}" class="btn btn-success btn-sm ms-2">
                                            <i class="fas fa-edit me-1"></i>Modifier
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="text-muted mb-3">Aucune consultation</h3>
                        <p class="text-muted mb-4">Vous n'avez pas encore de consultations programmées</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if(method_exists($consultations, 'hasPages') && $consultations->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    <nav>
                        <ul class="pagination">
                            @if($consultations->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Précédent</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $consultations->previousPageUrl() }}">Précédent</a>
                                </li>
                            @endif

                            @foreach($consultations->getUrlRange(1, $consultations->lastPage()) as $page => $url)
                                <li class="page-item {{ $consultations->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endforeach

                            @if($consultations->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $consultations->nextPageUrl() }}">Suivant</a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">Suivant</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            @endif
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation pour les cartes de consultation
        document.addEventListener('DOMContentLoaded', function() {
            const consultationCards = document.querySelectorAll('.consultation-card');
            consultationCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>