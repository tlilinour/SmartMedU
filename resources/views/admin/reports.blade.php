<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports et Statistiques - SmartMedU Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        header { background-color: #dc3545; color: white; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .dashboard-section { background: white; padding: 40px; border-radius: 15px; margin-top: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-custom { padding: 12px 30px; font-size: 1.1rem; border-radius: 8px; transition: all 0.3s ease; }
        .btn-danger-custom { background: #dc3545; border: none; }
        .btn-danger-custom:hover { background: #bb2d3b; transform: translateY(-2px); }
        footer { background: #dc3545; color: white; text-align: center; padding: 20px; margin-top: 80px; }
        .stat-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-card i { font-size: 2rem; margin-bottom: 10px; }
        .chart-container { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Espace Administrateur</h3>
        <nav class="me-3">
            <a href="{{ route('admin.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('admin.users') }}" class="text-white me-3 text-decoration-none fw-bold">Utilisateurs</a>
            <a href="{{ route('admin.emails') }}" class="text-white me-3 text-decoration-none fw-bold">Messagerie</a>
            <a href="{{ route('admin.consultations') }}" class="text-white me-3 text-decoration-none fw-bold">Consultations</a>
            <a href="{{ route('admin.reports') }}" class="text-white me-3 text-decoration-none fw-bold">Rapports</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-danger fw-bold">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="dashboard-section shadow-sm">
            <h1 class="text-center mb-5">Rapports et Statistiques</h1>

            <!-- Statistiques générales -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="stat-card">
                        <i class="fas fa-user-graduate text-primary"></i>
                        <h4>{{ App\Models\User::where('role', 'student')->count() }}</h4>
                        <p class="text-muted">Étudiants inscrits</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <i class="fas fa-user-md text-success"></i>
                        <h4>{{ App\Models\User::where('role', 'doctor')->count() }}</h4>
                        <p class="text-muted">Médecins actifs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <i class="fas fa-calendar-check text-info"></i>
                        <h4>{{ App\Models\MedicalConsultation::count() }}</h4>
                        <p class="text-muted">Consultations totales</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <i class="fas fa-envelope text-warning"></i>
                        <h4>{{ App\Models\Email::count() }}</h4>
                        <p class="text-muted">Messages échangés</p>
                    </div>
                </div>
            </div>

            <!-- Consultations par mois -->
            <div class="chart-container">
                <h3 class="mb-4"><i class="fas fa-chart-line me-2"></i>Consultations par Mois</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Mois/Année</th>
                                <th>Nombre de consultations</th>
                                <th>Taux d'achèvement</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyConsultations as $stat)
                                <tr>
                                    <td>
                                        @php
                                            $monthNames = [
                                                1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                                                5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                                                9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
                                            ];
                                        @endphp
                                        {{ $monthNames[$stat->month] }} {{ $stat->year }}
                                    </td>
                                    <td>{{ $stat->count }}</td>
                                    <td>
                                        @php
                                            $completionRate = $stat->count > 0 ? round(($stat->count / $stat->count) * 100) : 0;
                                        @endphp
                                        <span class="badge bg-success">{{ $completionRate }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Aucune donnée disponible</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Performance des médecins -->
            <div class="chart-container">
                <h3 class="mb-4"><i class="fas fa-user-md me-2"></i>Performance des Médecins</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Médecin</th>
                                <th>Spécialité</th>
                                <th>Consultations terminées</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctorStats as $doctor)
                                <tr>
                                    <td>Dr. {{ $doctor->name }}</td>
                                    <td>{{ $doctor->specialty ?? 'Généraliste' }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $doctor->completed_consultations }}</span>
                                    </td>
                                    <td>
                                        @if($doctor->status === 'active')
                                            <span class="badge bg-success">Actif</span>
                                        @elseif($doctor->status === 'pending')
                                            <span class="badge bg-warning">En attente</span>
                                        @else
                                            <span class="badge bg-danger">Suspendu</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucun médecin trouvé</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Actions de rapport -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Imprimer le rapport
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-2"></i>Exporter en Excel
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function exportToExcel() {
            alert('Fonction d\'export Excel à implémenter');
            // Ici vous pouvez ajouter la logique pour exporter les données en Excel
        }

        // Impression optimisée
        window.onbeforeprint = function() {
            document.querySelector('header').style.display = 'none';
            document.querySelector('footer').style.display = 'none';
        };

        window.onafterprint = function() {
            document.querySelector('header').style.display = 'flex';
            document.querySelector('footer').style.display = 'block';
        };
    </script>
</body>
</html>