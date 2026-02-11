<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports Médicaux - SmartMedU</title>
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
        .report-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #198754;
            transition: all 0.3s ease;
        }
        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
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
        .btn-success-custom {
            background: #198754;
            border: none;
        }
        .btn-success-custom:hover {
            background: #157347;
            transform: translateY(-2px);
        }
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
        .report-meta {
            color: #6c757d;
            font-size: 0.875rem;
        }
        .diagnosis-preview {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #0d6efd;
            margin: 10px 0;
        }
        .treatment-preview {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #ffc107;
            margin: 10px 0;
        }
        .action-buttons {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .report-card:hover .action-buttons {
            opacity: 1;
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .report-card {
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
            <a href="{{ route('doctor.my-appointments') }}" class="text-white me-3 text-decoration-none fw-bold">Mes Rendez-vous</a>
            <a href="{{ route('doctor.medical-reports') }}" class="text-white me-3 text-decoration-none fw-bold">Rapports</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-primary fw-bold">
                    <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                </button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="dashboard-section shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="text-center mb-0">Rapports Médicaux</h1>
                <div class="text-muted">
                    <i class="fas fa-file-medical me-2"></i>
                    {{ $consultations->count() }} consultation(s) terminée(s)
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

            <!-- Liste des rapports -->
            <div class="reports-list">
                @forelse($consultations as $consultation)
                    <div class="report-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="text-dark mb-0 me-3">{{ $consultation->student->name }}</h5>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Terminée
                                    </span>
                                </div>
                                
                                <p class="report-meta mb-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    Consultation du {{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }}
                                    à {{ $consultation->consultation_time }}
                                </p>
                                
                                @if($consultation->reason)
                                    <p class="mb-2"><strong>Motif :</strong> {{ $consultation->reason }}</p>
                                @endif
                                
                                @if($consultation->diagnosis)
                                    <div class="diagnosis-preview">
                                        <strong><i class="fas fa-stethoscope me-1"></i>Diagnostic :</strong>
                                        <p class="mb-0 mt-1">{{ Str::limit($consultation->diagnosis, 150) }}</p>
                                    </div>
                                @endif
                                
                                @if($consultation->treatment)
                                    <div class="treatment-preview">
                                        <strong><i class="fas fa-pills me-1"></i>Traitement :</strong>
                                        <p class="mb-0 mt-1">{{ Str::limit($consultation->treatment, 150) }}</p>
                                    </div>
                                @endif
                                
                                @if($consultation->prescription)
                                    <p class="mb-2"><strong>Prescription :</strong> {{ Str::limit($consultation->prescription, 100) }}</p>
                                @endif
                                
                                <div class="report-meta">
                                    <i class="fas fa-user me-1"></i>
                                    Étudiant - {{ $consultation->student->email }}
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-end">
                                <div class="action-buttons">
                                    <a href="{{ route('doctor.medical-reports.generate', $consultation) }}" 
                                       target="_blank"
                                       class="btn btn-success-custom btn-sm">
                                        <i class="fas fa-file-pdf me-1"></i>Générer PDF
                                    </a>
                                    <a href="{{ route('doctor.medical-reports.edit', $consultation) }}" 
                                       class="btn btn-primary btn-sm ms-2">
                                        <i class="fas fa-edit me-1"></i>Modifier
                                    </a>
                                </div>
                                
                                <!-- Informations de génération -->
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Cliquez sur "Générer PDF" pour créer un rapport médical
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-file-medical-alt"></i>
                        </div>
                        <h3 class="text-muted mb-3">Aucun rapport disponible</h3>
                        <p class="text-muted mb-4">
                            Les rapports médicaux sont disponibles pour les consultations terminées.<br>
                            Complétez d'abord vos consultations pour générer des rapports.
                        </p>
                        <a href="{{ route('doctor.my-appointments') }}" class="btn btn-primary-custom btn-custom">
                            <i class="fas fa-calendar me-2"></i>Voir mes rendez-vous
                        </a>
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
        // Animation pour les cartes de rapport
        document.addEventListener('DOMContentLoaded', function() {
            const reportCards = document.querySelectorAll('.report-card');
            reportCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });

            // Confirmation avant génération PDF
            const pdfButtons = document.querySelectorAll('a[href*="generate"]');
            pdfButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const studentName = this.closest('.report-card').querySelector('h5').textContent;
                    if (!confirm(`Générer le rapport PDF pour ${studentName} ?`)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>