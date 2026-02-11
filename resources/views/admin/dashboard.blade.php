<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-block {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <header class="bg-danger text-white p-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>SmartMedU - Administration
                </h3>
                <nav>
                    <a href="{{ route('admin.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                        <i class="fas fa-home me-1"></i>Tableau de Bord
                    </a>
                    <a href="{{ route('admin.users') }}" class="text-white me-3 text-decoration-none fw-bold">
                        <i class="fas fa-users me-1"></i>Utilisateurs
                    </a>
                    <a href="{{ route('admin.supervision') }}" class="text-white me-3 text-decoration-none fw-bold">
                        <i class="fas fa-chart-line me-1"></i>Supervision
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light text-danger fw-bold">
                            <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                        </button>
                    </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-danger">
                        <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord Administrateur
                    </h1>
                    <div class="text-muted">
                        {{ now()->format('d/m/Y H:i') }}
                    </div>
                </div>
                
                <!-- Indicateurs -->
                <div class="row mb-5">
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-0">{{ $stats['total_students'] + $stats['total_doctors'] + $stats['total_admins'] }}</h2>
                                    <p class="mb-0">Utilisateurs Total</p>
                                </div>
                                <i class="fas fa-users fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #198754, #20c997);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-0">{{ $stats['total_students'] }}</h2>
                                    <p class="mb-0">Étudiants</p>
                                </div>
                                <i class="fas fa-user-graduate fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-0">{{ $stats['total_doctors'] }}</h2>
                                    <p class="mb-0">Médecins</p>
                                </div>
                                <i class="fas fa-user-md fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-0">{{ $stats['pending_doctors'] }}</h2>
                                    <p class="mb-0">En Attente</p>
                                </div>
                                <i class="fas fa-clock fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Rapide -->
                <div class="row mb-5">
                    <div class="col-md-12">
                        <h3 class="mb-4">
                            <i class="fas fa-rocket me-2"></i>Actions Rapides
                        </h3>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-block d-flex align-items-center justify-content-center">
                            <i class="fas fa-users me-2 fa-lg"></i>
                            <div>
                                <strong>Gestion des Utilisateurs</strong>
                                <br>
                                <small class="text-muted">Créer, modifier, supprimer</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.supervision') }}" class="btn btn-outline-success btn-block d-flex align-items-center justify-content-center">
                            <i class="fas fa-eye me-2 fa-lg"></i>
                            <div>
                                <strong>Supervision Générale</strong>
                                <br>
                                <small class="text-muted">Vue d'ensemble</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.reports-statistics') }}" class="btn btn-outline-info btn-block d-flex align-items-center justify-content-center">
                            <i class="fas fa-chart-bar me-2 fa-lg"></i>
                            <div>
                                <strong>Rapports Statistiques</strong>
                                <br>
                                <small class="text-muted">Analyses et données</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.message-moderation') }}" class="btn btn-outline-warning btn-block d-flex align-items-center justify-content-center">
                            <i class="fas fa-comments me-2 fa-lg"></i>
                            <div>
                                <strong>Modération</strong>
                                <br>
                                <small class="text-muted">Messages en attente</small>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Médecins récents -->
                @if(isset($recentDoctors) && $recentDoctors->count() > 0)
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-md me-2"></i>Médecins Récemment Inscrits
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Spécialité</th>
                                        <th>Date d'inscription</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentDoctors as $doctor)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    {{ substr($doctor->name, 0, 1) }}
                                                </div>
                                                <strong>{{ $doctor->name }}</strong>
                                            </div>
                                        </td>
                                        <td>{{ $doctor->email }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $doctor->specialty ?? 'Non spécifiée' }}</span>
                                        </td>
                                        <td>{{ $doctor->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            @if($doctor->status == 'active')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Actif
                                                </span>
                                            @elseif($doctor->status == 'pending')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>En attente
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-ban me-1"></i>Suspendu
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.users.edit', $doctor) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($doctor->status == 'pending')
                                                <form action="{{ route('admin.users.approve', $doctor) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" 
                                                            onclick="return confirm('Approuver ce médecin ?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-user-md fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun médecin récent</h4>
                        <p class="text-muted">Aucun médecin ne s'est inscrit récemment.</p>
                        <a href="{{ route('register.doctor') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Ajouter un médecin
                        </a>
                    </div>
                </div>
                @endif

                <!-- Informations système -->
                <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h5>
                                <i class="fas fa-info-circle me-2"></i>Informations Système
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li><strong>Version :</strong> SmartMedU v1.0</li>
                                        <li><strong>Environnement :</strong> Développement</li>
                                        <li><strong>Dernière mise à jour :</strong> {{ now()->format('d/m/Y') }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li><strong>Support :</strong> contact@smartmedu.tn</li>
                                        <li><strong>Documentation :</strong> Disponible</li>
                                        <li><strong>Statut :</strong> <span class="badge bg-success">En ligne</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-danger text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">
                © 2025 SmartMedU - Tous droits réservés | 
                <i class="fas fa-heart text-warning mx-1"></i>
                Conçu pour la santé étudiante
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes de statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Mise à jour en temps réel de l'heure
        function updateTime() {
            const now = new Date();
            const timeElement = document.querySelector('.text-muted');
            if (timeElement) {
                timeElement.textContent = now.toLocaleDateString('fr-FR') + ' ' + now.toLocaleTimeString('fr-FR');
            }
        }
        
        setInterval(updateTime, 60000); // Mise à jour toutes les minutes
    </script>
</body>
</html>