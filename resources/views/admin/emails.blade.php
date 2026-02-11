<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie Admin - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        header { background-color: #dc3545; color: white; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .dashboard-section { background: white; padding: 40px; border-radius: 15px; margin-top: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .email-card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #dc3545; transition: all 0.3s ease; }
        .email-card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
        .email-card.unread { background: #f0f8ff; border-left: 4px solid #007bff; }
        .btn-custom { padding: 12px 30px; font-size: 1.1rem; border-radius: 8px; transition: all 0.3s ease; }
        .btn-danger-custom { background: #dc3545; border: none; }
        .btn-danger-custom:hover { background: #bb2d3b; transform: translateY(-2px); }
        footer { background: #dc3545; color: white; text-align: center; padding: 20px; margin-top: 80px; }
        .email-preview { color: #6c757d; line-height: 1.4; }
        .email-meta { color: #6c757d; font-size: 0.875rem; }
        .badge-new { background: #dc3545; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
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
                <h1 class="text-center mb-0">Messagerie Administrateur</h1>
                <a href="{{ route('admin.emails.create') }}" class="btn btn-danger-custom btn-custom">
                    <i class="fas fa-plus me-2"></i>Nouveau Message
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Liste des emails -->
            <div class="emails-list">
                @forelse($emails as $email)
                    <div class="email-card {{ !$email->is_read && $email->to_user_id === Auth::id() ? 'unread' : '' }}">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="fw-bold me-3">
                                        @if($email->from_user_id === Auth::id())
                                            <i class="fas fa-paper-plane text-primary me-2"></i>
                                            À: {{ $email->receiver->name }}
                                        @else
                                            <i class="fas fa-envelope text-success me-2"></i>
                                            De: {{ $email->sender->name }}
                                        @endif
                                    </span>
                                    @if(!$email->is_read && $email->to_user_id === Auth::id())
                                        <span class="badge-new">
                                            <i class="fas fa-circle me-1"></i>Nouveau
                                        </span>
                                    @endif
                                </div>
                                
                                <a href="{{ route('admin.emails.show', $email) }}" class="text-decoration-none">
                                    <h5 class="text-dark mb-2">{{ $email->subject }}</h5>
                                    <p class="email-preview mb-2">
                                        {{ Str::limit($email->message, 150) }}
                                    </p>
                                </a>
                                
                                <div class="email-meta">
                                    <i class="far fa-clock me-1"></i>
                                    {{ $email->created_at->format('d/m/Y à H:i') }}
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-end">
                                <div class="btn-group">
                                    @if($email->from_user_id === Auth::id())
                                        <form action="{{ route('admin.emails.delete', $email) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Supprimer cet email ?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.emails.show', $email) }}" class="btn btn-primary btn-sm ms-2">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun message</h4>
                        <p class="text-muted">Votre boîte de réception est vide</p>
                        <a href="{{ route('admin.emails.create') }}" class="btn btn-danger-custom btn-custom">
                            <i class="fas fa-plus me-2"></i>Écrire votre premier message
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($emails->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $emails->links() }}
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