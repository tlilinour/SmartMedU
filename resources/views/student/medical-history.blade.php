<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique Médical - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .history-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .visit-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }
        .visit-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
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
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        @media (max-width: 768px) {
            .history-section {
                padding: 20px;
            }
            .visit-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Historique Médical</h3>
        <nav class="me-3">
            <a href="{{ route('student.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('student.messages') }}" class="text-white me-3 text-decoration-none fw-bold">Messagerie</a>
            <a href="{{ route('student.chatbot') }}" class="text-white me-3 text-decoration-none fw-bold">Chatbot</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-primary fw-bold">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="history-section shadow-sm">
            <h1 class="text-center mb-5">Vos Consultations Médicales</h1>
            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3>Historique des visites</h3>
                        <div class="badge bg-primary fs-6">
                            Total : {{ $visits->count() }} consultations
                        </div>
                    </div>
                </div>
            </div>

            @if($visits->count() > 0)
                <div class="row">
                    @foreach($visits as $visit)
                        <div class="col-12 mb-4">
                            <div class="visit-card">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4 class="text-primary">Consultation avec Dr. {{ $visit->doctor->name ?? 'Médecin' }}</h4>
                                        <p class="text-muted mb-3">
                                            <i class="far fa-calendar me-2"></i>
                                            {{ $visit->visit_date->format('d/m/Y') }}
                                        </p>
                                        <p class="fw-bold mb-3">{{ $visit->reason }}</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-success fs-6">Terminée</span>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <h6 class="fw-bold mb-3">Diagnostic</h6>
                                            @if($visit->diagnosis)
                                                <p class="mb-0">{{ $visit->diagnosis }}</p>
                                            @else
                                                <p class="text-muted mb-0 italic">Aucun diagnostic renseigné</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <h6 class="fw-bold mb-3">Prescription</h6>
                                            @if($visit->prescription)
                                                <p class="mb-0 whitespace-pre-wrap">{{ $visit->prescription }}</p>
                                            @else
                                                <p class="text-muted mb-0 italic">Aucune prescription</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($visit->notes)
                                    <div class="info-box mt-3">
                                        <h6 class="fw-bold mb-3">Notes du médecin</h6>
                                        <p class="mb-0 whitespace-pre-wrap">{{ $visit->notes }}</p>
                                    </div>
                                @endif

                                <div class="row mt-4 pt-3 border-top">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between text-muted small">
                                            <span>Consultation enregistrée le {{ $visit->created_at->format('d/m/Y') }}</span>
                                            <span>Mise à jour : {{ $visit->updated_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ✅ SECTION PAGINATION CORRIGÉE -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="text-muted">
                            Affichage de {{ $visits->count() }} consultation(s)
                        </p>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#6c757d" viewBox="0 0 24 24">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-muted">Aucune consultation</h3>
                    <p class="text-muted mb-4">Vous n'avez pas encore de consultations médicales enregistrées.</p>
                    <a href="#" class="btn btn-primary btn-custom btn-primary-custom">
                        Prendre un rendez-vous
                    </a>
                </div>
            @endif
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>