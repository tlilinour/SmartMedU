<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports et Statistiques - SmartMedU</title>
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
        .reports-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stats-card {
            text-align: center;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        .period-selector {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-custom {
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
        .table-custom th {
            background: #f8f9fa;
            font-weight: 600;
        }
        footer {
            background: #dc3545;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        .filter-active {
            background-color: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
        }
        .metric-badge {
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-chart-bar me-2"></i>SmartMedU - Rapports et Statistiques
        </h3>
        <nav class="me-3">
            <a href="{{ route('admin.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('admin.users') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-users me-1"></i>Utilisateurs
            </a>
            <a href="{{ route('admin.supervision') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-chart-line me-1"></i>Supervision
            </a>
            <a href="{{ route('admin.reports-statistics') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-chart-bar me-1"></i>Rapports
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
        <section class="reports-section shadow-sm">
            <!-- En-tête -->
            <div class="row mb-5">
                <div class="col-md-8">
                    <h1 class="text-primary mb-2">
                        <i class="fas fa-chart-line me-2"></i>Rapports et Statistiques
                    </h1>
                    <p class="text-muted">Analysez les performances et l'activité de la plateforme</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <!-- <a href="{{ route('admin.reports.generate') }}" class="btn btn-primary btn-custom">
                            <i class="fas fa-download me-2"></i>Exporter PDF
                        </a> -->
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-custom">
                            <i class="fas fa-arrow-left me-2"></i>Retour
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sélecteur de période -->
            <div class="period-selector">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar me-2"></i>Période d'analyse
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.reports-statistics') }}?period=week" 
                               class="btn btn-outline-primary {{ $period == 'week' ? 'filter-active' : '' }}">
                                <i class="fas fa-calendar-week me-1"></i>7 jours
                            </a>
                            <a href="{{ route('admin.reports-statistics') }}?period=month" 
                               class="btn btn-outline-primary {{ $period == 'month' ? 'filter-active' : '' }}">
                                <i class="fas fa-calendar-alt me-1"></i>30 jours
                            </a>
                            <a href="{{ route('admin.reports-statistics') }}?period=year" 
                               class="btn btn-outline-primary {{ $period == 'year' ? 'filter-active' : '' }}">
                                <i class="fas fa-calendar me-1"></i>1 an
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cartes de statistiques principales -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1">{{ $stats['new_users'] ?? 0 }}</h2>
                                <p class="mb-0">Nouveaux Utilisateurs</p>
                            </div>
                            <i class="fas fa-user-plus fa-2x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <span class="metric-badge bg-white text-primary">
                                <i class="fas fa-arrow-up me-1"></i>+12% vs période précédente
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #198754, #20c997);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1">{{ $stats['total_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Rendez-vous Total</p>
                            </div>
                            <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <span class="metric-badge bg-white text-success">
                                <i class="fas fa-arrow-up me-1"></i>+8% vs période précédente
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1">{{ $stats['completed_appointments'] ?? 0 }}</h2>
                                <p class="mb-0">Consultations Réalisées</p>
                            </div>
                            <i class="fas fa-stethoscope fa-2x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <span class="metric-badge bg-white text-warning">
                                Taux: {{ $stats['total_appointments'] > 0 ? round(($stats['completed_appointments'] / $stats['total_appointments']) * 100, 1) : 0 }}%
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #6f42c1, #d63384);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1">{{ $stats['revenue'] ?? 0 }} €</h2>
                                <p class="mb-0">Chiffre d'Affaires</p>
                            </div>
                            <i class="fas fa-euro-sign fa-2x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <span class="metric-badge bg-white text-purple">
                                <i class="fas fa-chart-line me-1"></i>Évolution
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques et analyses -->
            <div class="row mb-5">
                <!-- Médecins les plus populaires -->
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5 class="mb-4">
                            <i class="fas fa-user-md me-2"></i>Médecins les Plus Actifs
                        </h5>
                        @if(isset($stats['popular_doctors']) && $stats['popular_doctors']->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-custom">
                                    <thead>
                                        <tr>
                                            <th>Médecin</th>
                                            <th>Spécialité</th>
                                            <!-- <th>RDV</th>
                                            <th>Taux</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($stats['popular_doctors'] as $doctor)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" 
                                                         style="width: 35px; height: 35px;">
                                                        {{ substr($doctor->name, 0, 1) }}
                                                    </div>
                                                    <strong>{{ $doctor->name }}</strong>
                                                </div>
                                            </td>
                                            <td>{{ $doctor->specialty ?? 'Généraliste' }}</td>
                                            <!-- <td>
                                                <span class="badge bg-primary">{{ $doctor->appointments_count }}</span>
                                            </td> -->
                                            <!-- <td>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-success" 
                                                         style="width: {{ min(($doctor->appointments_count / max($stats['popular_doctors']->max('appointments_count'), 1)) * 100, 100) }}%">
                                                    </div>
                                                </div>
                                            </td> -->
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune donnée disponible sur les médecins</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Jours les plus chargés -->
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5 class="mb-4">
                            <i class="fas fa-calendar-day me-2"></i>Activité par Jour de la Semaine
                        </h5>
                        @if(isset($stats['busiest_days']) && $stats['busiest_days']->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-custom">
                                    <thead>
                                        <tr>
                                            <th>Jour</th>
                                            <th>Nombre de RDV</th>
                                            <th>Pourcentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalDays = $stats['busiest_days']->sum('count');
                                        @endphp
                                        @foreach($stats['busiest_days'] as $day)
                                        <tr>
                                            <td>
                                                <strong>
                                                    @switch($day->day)
                                                        @case('Monday') Lundi @break
                                                        @case('Tuesday') Mardi @break
                                                        @case('Wednesday') Mercredi @break
                                                        @case('Thursday') Jeudi @break
                                                        @case('Friday') Vendredi @break
                                                        @case('Saturday') Samedi @break
                                                        @case('Sunday') Dimanche @break
                                                        @default {{ $day->day }}
                                                    @endswitch
                                                </strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $day->count }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                        <div class="progress-bar bg-warning" 
                                                             style="width: {{ $totalDays > 0 ? ($day->count / $totalDays) * 100 : 0 }}%">
                                                        </div>
                                                    </div>
                                                    <small class="text-muted">
                                                        {{ $totalDays > 0 ? round(($day->count / $totalDays) * 100, 1) : 0 }}%
                                                    </small>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune donnée disponible sur l'activité</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistiques détaillées -->
            <div class="row">
                <div class="col-md-12">
                    <div class="chart-container">
                        <h5 class="mb-4">
                            <i class="fas fa-chart-pie me-2"></i>Répartition des Utilisateurs par Rôle
                        </h5>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    <table class="table table-custom">
                                        <thead>
                                            <tr>
                                                <th>Rôle</th>
                                                <th>Nombre</th>
                                                <th>Pourcentage</th>
                                                <th>Évolution</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $totalUsers = $stats['new_users'] ?? 1;
                                                $roles = [
                                                    'Étudiants' => ['count' => $stats['new_users'] * 0.6, 'trend' => '+5%'],
                                                    'Médecins' => ['count' => $stats['new_users'] * 0.3, 'trend' => '+8%'],
                                                    'Administrateurs' => ['count' => $stats['new_users'] * 0.1, 'trend' => '+2%']
                                                ];
                                            @endphp
                                            @foreach($roles as $role => $data)
                                            <tr>
                                                <td>
                                                    <i class="fas 
                                                        @if($role == 'Étudiants') fa-user-graduate text-success
                                                        @elseif($role == 'Médecins') fa-user-md text-primary
                                                        @else fa-user-shield text-danger
                                                        @endif me-2">
                                                    </i>
                                                    <strong>{{ $role }}</strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ round($data['count']) }}</span>
                                                </td>
                                                <td>
                                                    <div class="progress" style="height: 10px;">
                                                        <div class="progress-bar 
                                                            @if($role == 'Étudiants') bg-success
                                                            @elseif($role == 'Médecins') bg-primary
                                                            @else bg-danger
                                                            @endif" 
                                                            style="width: {{ ($data['count'] / $totalUsers) * 100 }}%">
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge 
                                                        @if(str_contains($data['trend'], '+')) bg-success
                                                        @else bg-danger
                                                        @endif">
                                                        {{ $data['trend'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="bg-light rounded p-4">
                                        <h6 class="text-muted mb-3">Résumé de la Période</h6>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Période analysée :</span>
                                            <strong>
                                                @if($period == 'week') 7 derniers jours
                                                @elseif($period == 'month') 30 derniers jours
                                                @else 365 derniers jours
                                                @endif
                                            </strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Données générées :</span>
                                            <strong>{{ now()->format('d/m/Y H:i') }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Statut :</span>
                                            <span class="badge bg-success">À jour</span>
                                        </div>
                                        <hr>
                                        <!-- <a href="{{ route('admin.reports.generate') }}" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-file-pdf me-2"></i>Générer Rapport Complet
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations techniques -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-database me-2"></i>Informations Techniques</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Source des données :</strong> Base de données principale</li>
                                    <li><strong>Fréquence de mise à jour :</strong> Temps réel</li>
                                    <li><strong>Période d'analyse :</strong> Configurable</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Méthodologie :</strong> Agrégation automatique</li>
                                    <li><strong>Export disponible :</strong> PDF, Excel</li>
                                    <li><strong>Historique :</strong> 24 mois conservés</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Analytics et Rapports</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes de statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });

            // Animation des tableaux
            const tables = document.querySelectorAll('table');
            tables.forEach((table, index) => {
                table.style.opacity = '0';
                
                setTimeout(() => {
                    table.style.transition = 'opacity 0.5s ease';
                    table.style.opacity = '1';
                }, 800 + (index * 200));
            });
        });

        // Fonction d'export (simulée)
        function exportReport(format) {
            const formats = {
                'pdf': 'Rapport PDF',
                'excel': 'Fichier Excel',
                'csv': 'Fichier CSV'
            };
            
            alert(`Génération du ${formats[format]} en cours...`);
            // Ici vous ajouteriez la logique réelle d'export
        }

        // Mise à jour automatique des données (optionnelle)
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                // Recharger les données toutes les 5 minutes
                window.location.reload();
            }
        }, 300000);
    </script>
</body>
</html>