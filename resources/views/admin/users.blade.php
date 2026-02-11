<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - SmartMedU</title>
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
        .user-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #0d6efd; }
        .user-card.student { border-left-color: #0d6efd; }
        .user-card.doctor { border-left-color: #198754; }
        .user-card.admin { border-left-color: #dc3545; }
        .role-badge { font-size: 0.75rem; padding: 4px 8px; border-radius: 12px; }
        .badge-student { background: #0d6efd; color: white; }
        .badge-doctor { background: #198754; color: white; }
        .badge-admin { background: #dc3545; color: white; }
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
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="text-center mb-0">Gestion des Utilisateurs</h1>
                <div class="text-muted">
                    <i class="fas fa-users me-2"></i>
                    {{ $users->total() }} utilisateur(s)
                </div>
            </div>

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

            <!-- Filtres -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Filtres</h6>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">Tous</a>
                                <a href="{{ route('admin.users') }}?role=student" class="btn btn-outline-primary">Étudiants</a>
                                <a href="{{ route('admin.users') }}?role=doctor" class="btn btn-outline-success">Médecins</a>
                                <a href="{{ route('admin.users') }}?role=admin" class="btn btn-outline-danger">Admins</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des utilisateurs -->
            <div class="users-list">
                @forelse($users as $user)
                    <div class="user-card {{ $user->role }}">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="mb-0 me-3">{{ $user->name }}</h5>
                                    <span class="role-badge badge-{{ $user->role }}">
                                        @if($user->role === 'student')
                                            <i class="fas fa-user-graduate me-1"></i>Étudiant
                                        @elseif($user->role === 'doctor')
                                            <i class="fas fa-user-md me-1"></i>Médecin
                                        @else
                                            <i class="fas fa-user-shield me-1"></i>Administrateur
                                        @endif
                                    </span>
                                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : ($user->status === 'pending' ? 'warning' : 'danger') }} ms-2">
                                        {{ $user->status === 'active' ? 'Actif' : ($user->status === 'pending' ? 'En attente' : 'Suspendu') }}
                                    </span>
                                </div>
                                
                                <p class="mb-1"><i class="fas fa-envelope me-2"></i>{{ $user->email }}</p>
                                
                                @if($user->role === 'doctor')
                                    <p class="mb-1"><i class="fas fa-stethoscope me-2"></i>{{ $user->specialty ?? 'Non spécifié' }}</p>
                                    <p class="mb-1"><i class="fas fa-id-card me-2"></i>{{ $user->medical_license ?? 'N/A' }}</p>
                                @endif
                                
                                <p class="text-muted mb-0">
                                    <small>
                                        <i class="fas fa-calendar me-1"></i>
                                        Inscrit le {{ $user->created_at->format('d/m/Y') }}
                                    </small>
                                </p>
                            </div>
                            
                            <div class="col-md-4 text-end">
                                <div class="btn-group">
                                    @if($user->role === 'doctor' && $user->status === 'pending')
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" 
                                                    onclick="return confirm('Approuver ce médecin ?')">
                                                <i class="fas fa-check me-1"></i>Approuver
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($user->status === 'active' && $user->id !== Auth::id())
                                        <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm ms-1"
                                                    onclick="return confirm('Suspendre cet utilisateur ?')">
                                                <i class="fas fa-pause me-1"></i>Suspendre
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($user->status === 'suspended')
                                        <form action="{{ route('admin.users.activate', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm ms-1"
                                                    onclick="return confirm('Activer cet utilisateur ?')">
                                                <i class="fas fa-play me-1"></i>Activer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun utilisateur trouvé</h4>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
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