<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - SmartMedU</title>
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
        .user-card { 
            border-left: 4px solid #dc3545; 
            background: white; 
            padding: 20px; 
            margin-bottom: 15px; 
            border-radius: 8px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .user-card.doctor { border-left-color: #0d6efd; }
        .user-card.student { border-left-color: #198754; }
        .user-card.admin { border-left-color: #dc3545; }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            margin-right: 15px;
        }
        .avatar-student { background: linear-gradient(135deg, #198754, #20c997); }
        .avatar-doctor { background: linear-gradient(135deg, #0d6efd, #0dcaf0); }
        .avatar-admin { background: linear-gradient(135deg, #dc3545, #fd7e14); }
        .btn-custom { 
            padding: 6px 12px; 
            font-size: 0.85rem; 
            border-radius: 4px; 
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
        .stats-card.students { background: linear-gradient(135deg, #198754, #20c997); }
        .stats-card.doctors { background: linear-gradient(135deg, #0d6efd, #0dcaf0); }
        .stats-card.admins { background: linear-gradient(135deg, #dc3545, #fd7e14); }
        .stats-card.pending { background: linear-gradient(135deg, #ffc107, #fd7e14); }
        .user-meta {
            color: #6c757d;
            font-size: 0.875rem;
        }
        .action-buttons {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .user-card:hover .action-buttons {
            opacity: 1;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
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
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-users-cog me-2"></i>SmartMedU - Gestion des Utilisateurs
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
                    <h1 class="text-danger mb-2">
                        <i class="fas fa-users me-2"></i>Gestion des Utilisateurs
                    </h1>
                    <p class="text-muted">Administrez les comptes étudiants, médecins et administrateurs</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <a href="{{ route('register.admin') }}" class="btn btn-outline-danger">
                            <i class="fas fa-user-plus me-2"></i>Nouvel Admin
                        </a>
                        <a href="{{ route('register.doctor') }}" class="btn btn-outline-primary">
                            <i class="fas fa-user-md me-2"></i>Nouveau Médecin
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

            <!-- Cartes de statistiques -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="stats-card students">
                        <h2>{{ $stats['total_students'] }}</h2>
                        <p class="mb-0">Étudiants</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card doctors">
                        <h2>{{ $stats['total_doctors'] }}</h2>
                        <p class="mb-0">Médecins</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card admins">
                        <h2>{{ $stats['total_admins'] }}</h2>
                        <p class="mb-0">Administrateurs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card pending">
                        <h2>{{ $stats['pending_doctors'] }}</h2>
                        <p class="mb-0">En Attente</p>
                    </div>
                </div>
            </div>

            <!-- Filtres et recherche -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="btn-group" role="group">
                        <!-- CORRECTIONS : admin.users au lieu de admin.users-management -->
                        <a href="{{ route('admin.users') }}?role=all" 
                           class="btn btn-outline-danger {{ !request('role') || request('role') == 'all' ? 'filter-active' : '' }}">
                            <i class="fas fa-list me-1"></i>Tous
                        </a>
                        <a href="{{ route('admin.users') }}?role=student" 
                           class="btn btn-outline-success {{ request('role') == 'student' ? 'filter-active' : '' }}">
                            <i class="fas fa-user-graduate me-1"></i>Étudiants
                        </a>
                        <a href="{{ route('admin.users') }}?role=doctor" 
                           class="btn btn-outline-primary {{ request('role') == 'doctor' ? 'filter-active' : '' }}">
                            <i class="fas fa-user-md me-1"></i>Médecins
                        </a>
                        <a href="{{ route('admin.users') }}?role=admin" 
                           class="btn btn-outline-dark {{ request('role') == 'admin' ? 'filter-active' : '' }}">
                            <i class="fas fa-user-shield me-1"></i>Admins
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- CORRECTION : action="{{ route('admin.users') }}" -->
                    <form method="GET" action="{{ route('admin.users') }}" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Rechercher un utilisateur..." 
                               value="{{ request('search') }}"
                               aria-label="Rechercher">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-search"></i>
                        </button>
                        @if(request('search') || request('role') && request('role') != 'all')
                            <!-- CORRECTION : admin.users au lieu de admin.users-management -->
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Liste des utilisateurs -->
            <div class="users-list">
                @forelse($users as $user)
                    <div class="user-card {{ $user->role }}">
                        <div class="row align-items-center">
                            <!-- Avatar et informations de base -->
                            <div class="col-md-1">
                                <div class="user-avatar avatar-{{ $user->role }}">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            </div>
                            
                            <div class="col-md-7">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="text-dark mb-0 me-3">{{ $user->name }}</h5>
                                    <span class="badge 
                                        @if($user->role == 'student') bg-success
                                        @elseif($user->role == 'doctor') bg-primary
                                        @else bg-dark @endif me-2">
                                        <i class="fas fa-{{ $user->role == 'student' ? 'user-graduate' : ($user->role == 'doctor' ? 'user-md' : 'user-shield') }} me-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                    <span class="badge 
                                        @if($user->status == 'active') bg-success
                                        @elseif($user->status == 'pending') bg-warning
                                        @else bg-danger @endif">
                                        @if($user->status == 'active') 
                                            <i class="fas fa-check me-1"></i>Actif
                                        @elseif($user->status == 'pending') 
                                            <i class="fas fa-clock me-1"></i>En attente
                                        @else 
                                            <i class="fas fa-ban me-1"></i>Suspendu
                                        @endif
                                    </span>
                                </div>
                                
                                <p class="user-meta mb-2">
                                    <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                                </p>
                                
                                <!-- Informations spécifiques médecin -->
                                @if($user->role == 'doctor')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1">
                                                <strong>Spécialité :</strong> 
                                                <span class="text-info">{{ $user->specialty ?? 'Non spécifiée' }}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1">
                                                <strong>Licence :</strong> 
                                                <span class="text-muted">{{ $user->medical_license ?? 'Non renseignée' }}</span>
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Statistiques utilisateur -->
                                <div class="d-flex gap-3 mt-2">
                                    @if($user->role == 'doctor')
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-check me-1"></i>
                                            {{ $user->doctorAppointments->count() }} RDV
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $user->availableSlots->count() }} créneaux
                                        </small>
                                    @endif
                                    @if($user->role == 'student')
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $user->studentAppointments->count() }} consultations
                                        </small>
                                    @endif
                                </div>

                                <p class="user-meta mb-0 mt-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    Inscrit le {{ $user->created_at->format('d/m/Y') }}
                                    • Dernière connexion : 
                                    @if($user->last_login_at)
                                        {{ $user->last_login_at->diffForHumans() }}
                                    @else
                                        Jamais
                                    @endif
                                </p>
                            </div>
                            
                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="action-buttons">
                                    <div class="btn-group-vertical w-100">
                                        <!-- Actions pour les médecins en attente -->
                                        @if($user->role == 'doctor' && $user->status == 'pending')
                                            <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="d-inline w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-custom w-100 mb-1"
                                                        onclick="return confirm('Approuver ce médecin ? Il pourra alors recevoir des rendez-vous.')">
                                                    <i class="fas fa-check me-2"></i>Approuver
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Actions de suspension/activation -->
                                        @if($user->status == 'active' && $user->id !== auth()->id())
                                            <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="d-inline w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-custom w-100 mb-1"
                                                        onclick="return confirm('Suspendre cet utilisateur ? Il ne pourra plus se connecter.')">
                                                    <i class="fas fa-pause me-2"></i>Suspendre
                                                </button>
                                            </form>
                                        @elseif($user->status == 'suspended')
                                            <form action="{{ route('admin.users.activate', $user) }}" method="POST" class="d-inline w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-custom w-100 mb-1"
                                                        onclick="return confirm('Réactiver cet utilisateur ?')">
                                                    <i class="fas fa-play me-2"></i>Activer
                                                </button>
                                            </form>
                                        @endif

                                        <!-- CORRECTION : Bouton Modifier -->
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="btn btn-primary btn-custom w-100 mb-1">
                                            <i class="fas fa-edit me-2"></i>Modifier
                                        </a>

                                        <!-- Suppression (sauf soi-même) -->
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="d-inline w-100">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-custom w-100"
                                                        onclick="return confirm('⚠️ Supprimer définitivement cet utilisateur ? Cette action est irréversible !')">
                                                    <i class="fas fa-trash me-2"></i>Supprimer
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-outline-secondary btn-custom w-100" disabled>
                                                <i class="fas fa-user me-2"></i>Vous
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-users-slash fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">Aucun utilisateur trouvé</h3>
                        <p class="text-muted mb-4">
                            @if(request('search'))
                                Aucun utilisateur ne correspond à votre recherche "{{ request('search') }}".
                            @elseif(request('role') && request('role') != 'all')
                                Aucun utilisateur de type "{{ request('role') }}" trouvé.
                            @else
                                Aucun utilisateur n'est inscrit sur la plateforme.
                            @endif
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <!-- CORRECTION : admin.users au lieu de admin.users-management -->
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-2"></i>Réinitialiser
                            </a>
                            <a href="{{ route('register.doctor') }}" class="btn btn-primary">
                                <i class="fas fa-user-md me-2"></i>Ajouter un médecin
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-5">
                    <div class="text-muted">
                        Affichage de {{ $users->firstItem() }} à {{ $users->lastItem() }} sur {{ $users->total() }} utilisateurs
                    </div>
                    <nav aria-label="Pagination">
                        <ul class="pagination">
                            {{ $users->links() }}
                        </ul>
                    </nav>
                </div>
            @endif

            <!-- Panneau d'information admin -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-shield-alt me-2"></i>Panneau d'Administration</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>Les médecins en attente doivent être approuvés manuellement</li>
                                    <li>La suspension empêche la connexion mais conserve les données</li>
                                    <li>La suppression est définitive et irréversible</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li>Vérifiez les licences médicales avant d'approuver</li>
                                    <li>Contactez les utilisateurs suspendus avant suppression</li>
                                    <li>Conservez un historique des actions importantes</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Administration médicale</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes utilisateur
        document.addEventListener('DOMContentLoaded', function() {
            const userCards = document.querySelectorAll('.user-card');
            userCards.forEach((card, index) => {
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
        function confirmAction(action, userName) {
            const messages = {
                'delete': `⚠️ Êtes-vous ABSOLUMENT sûr de vouloir supprimer "${userName}" ? Cette action est IRREVERSIBLE !`,
                'suspend': `Suspendre l'utilisateur "${userName}" ? Il ne pourra plus se connecter.`,
                'approve': `Approuver le médecin "${userName}" ? Il pourra recevoir des rendez-vous.`
            };
            
            return confirm(messages[action] || 'Confirmer cette action ?');
        }

        // Recherche en temps réel (optionnel)
        document.querySelector('input[name="search"]')?.addEventListener('input', function(e) {
            if (this.value.length >= 3) {
                // Auto-submit après 1 seconde
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    this.form.submit();
                }, 1000);
            }
        });
    </script>
</body>
</html>