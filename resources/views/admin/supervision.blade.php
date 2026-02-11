<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervision - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        header { background-color: #dc3545; color: white; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .supervision-section { background: white; padding: 40px; border-radius: 15px; margin-top: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .metric-card { background: white; padding: 25px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .metric-card i { font-size: 2.5rem; margin-bottom: 15px; }
        .activity-card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #dc3545; }
        footer { background: #dc3545; color: white; text-align: center; padding: 20px; margin-top: 80px; }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Supervision Générale</h3>
        <nav class="me-3">
            <a href="{{ route('admin.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('admin.users') }}" class="text-white me-3 text-decoration-none fw-bold">Utilisateurs</a>
            <a href="{{ route('admin.supervision') }}" class="text-white me-3 text-decoration-none fw-bold">Supervision</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-danger fw-bold">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="supervision-section shadow-sm">
            <h1 class="text-center mb-5">Supervision Générale de la Plateforme</h1>

            <!-- Métriques principales -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="metric-card">
                        <i class="fas fa-users text-primary"></i>
                        <h3>{{ $metrics['total_users'] }}</h3>
                        <p class="text-muted mb-0">Utilisateurs totaux</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="metric-card">
                        <i class="fas fa-calendar-check text-success"></i>
                        <h3>{{ $metrics['total_appointments'] }}</h3>
                        <p class="text-muted mb-0">Rendez-vous total</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="metric-card">
                        <i class="fas fa-comments text-info"></i>
                        <h3>{{ $metrics['total_messages'] }}</h3>
                        <p class="text-muted mb-0">Messages échangés</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="metric-card">
                        <i class="fas fa-file-medical text-warning"></i>
                        <h3>{{ $metrics['total_reports'] }}</h3>
                        <p class="text-muted mb-0">Comptes-rendus</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Activité récente -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activité Récente</h5>
                        </div>
                        <div class="card-body">
                            @forelse($recentActivities as $activity)
                                <div class="activity-card">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="text-dark">{{ $activity->description }}</h6>
                                            <p class="text-muted mb-1 small">
                                                <i class="fas fa-user me-1"></i>{{ $activity->user->name }}
                                            </p>
                                            <p class="text-muted mb-0 small">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $activity->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        <span class="badge bg-secondary">{{ $activity->type }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Aucune activité récente</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Statistiques rapides -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Rendez-vous aujourd'hui :</strong>
                                <span class="badge bg-success float-end">{{ $metrics['today_appointments'] }}</span>
                            </div>
                            <div class="mb-3">
                                <strong>Nouveaux utilisateurs (7j) :</strong>
                                <span class="badge bg-info float-end">{{ $metrics['new_users_week'] }}</span>
                            </div>
                            <div class="mb-3">
                                <strong>Médecins actifs :</strong>
                                <span class="badge bg-warning float-end">{{ $metrics['active_doctors'] }}</span>
                            </div>
                            <div class="mb-3">
                                <strong>Taux de remplissage :</strong>
                                <span class="badge bg-danger float-end">{{ $metrics['fill_rate'] }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides admin -->
                    <div class="card mt-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.schedule-management') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-calendar-alt me-2"></i>Gérer les plannings
                                </a>
                                <a href="{{ route('admin.message-moderation') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-comments me-2"></i>Modérer les messages
                                </a>
                                <a href="{{ route('admin.reports-statistics') }}" class="btn btn-outline-info">
                                    <i class="fas fa-chart-pie me-2"></i>Rapports détaillés
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>