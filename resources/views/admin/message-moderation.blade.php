<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modération des Messages - SmartMedU</title>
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
        .message-card {
            border-left: 4px solid #ffc107;
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .message-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .message-card.approved { border-left-color: #198754; }
        .message-card.suspicious { border-left-color: #dc3545; }
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-custom {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-1px);
        }
        .filter-active {
            background-color: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
        }
        footer {
            background: #dc3545;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">
            <i class="fas fa-comments me-2"></i>SmartMedU - Modération des Messages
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
            <a href="{{ route('admin.message-moderation') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-comments me-1"></i>Modération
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
                    <h1 class="text-warning mb-2">
                        <i class="fas fa-shield-alt me-2"></i>Modération des Messages
                    </h1>
                    <p class="text-muted">Surveillez et modérez les échanges entre utilisateurs</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning">
                            <i class="fas fa-arrow-left me-2"></i>Retour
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
                    <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                        <h2>{{ $totalMessages }}</h2>
                        <p class="mb-0">Total Messages</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14);">
                        <h2>{{ $pendingModeration }}</h2>
                        <p class="mb-0">En Attente</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #dc3545, #fd7e14);">
                        <h2>{{ $suspiciousMessages }}</h2>
                        <p class="mb-0">Suspects</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #198754, #20c997);">
                        <h2>{{ $approvedMessages }}</h2>
                        <p class="mb-0">Approuvés</p>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.message-moderation') }}?filter=all" 
                           class="btn btn-outline-warning {{ !request('filter') || request('filter') == 'all' ? 'filter-active' : '' }}">
                            <i class="fas fa-list me-1"></i>Tous
                        </a>
                        <a href="{{ route('admin.message-moderation') }}?filter=pending" 
                           class="btn btn-outline-warning {{ request('filter') == 'pending' ? 'filter-active' : '' }}">
                            <i class="fas fa-clock me-1"></i>En Attente
                        </a>
                        <a href="{{ route('admin.message-moderation') }}?filter=suspicious" 
                           class="btn btn-outline-danger {{ request('filter') == 'suspicious' ? 'filter-active' : '' }}">
                            <i class="fas fa-exclamation-triangle me-1"></i>Suspects
                        </a>
                        <a href="{{ route('admin.message-moderation') }}?filter=approved" 
                           class="btn btn-outline-success {{ request('filter') == 'approved' ? 'filter-active' : '' }}">
                            <i class="fas fa-check me-1"></i>Approuvés
                        </a>
                        <a href="{{ route('admin.message-moderation') }}?filter=today" 
                           class="btn btn-outline-info {{ request('filter') == 'today' ? 'filter-active' : '' }}">
                            <i class="fas fa-calendar-day me-1"></i>Aujourd'hui
                        </a>
                    </div>
                </div>
            </div>

            <!-- Liste des messages -->
            <div class="messages-list">
                @forelse($messages as $message)
                    <div class="message-card 
                        @if($message->moderation_status == 'approved') approved
                        @elseif($message->is_suspicious) suspicious
                        @endif">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h6 class="text-dark mb-0 me-3">
                                        <i class="fas fa-user me-1"></i>{{ $message->sender->name }}
                                        <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                        <i class="fas fa-user me-1"></i>{{ $message->receiver->name }}
                                    </h6>
                                    <span class="badge 
                                        @if($message->moderation_status == 'approved') bg-success
                                        @elseif($message->is_suspicious) bg-danger
                                        @else bg-warning @endif me-2">
                                        @if($message->moderation_status == 'approved') 
                                            <i class="fas fa-check me-1"></i>Approuvé
                                        @elseif($message->is_suspicious)
                                            <i class="fas fa-exclamation-triangle me-1"></i>Suspect
                                        @else
                                            <i class="fas fa-clock me-1"></i>En attente
                                        @endif
                                    </span>
                                    @if($message->is_suspicious)
                                    <span class="badge bg-dark">
                                        <i class="fas fa-robot me-1"></i>Détection IA
                                    </span>
                                    @endif
                                </div>
                                
                                <h6 class="text-primary mb-2">{{ $message->subject }}</h6>
                                <p class="text-muted mb-3">{{ Str::limit($message->content, 200) }}</p>
                                
                                <div class="d-flex gap-4">
                                    <small class="text-muted">
                                        <i class="fas fa-envelope me-1"></i>
                                        {{ $message->sender->email }}
                                    </small>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $message->created_at->format('d/m/Y H:i') }}
                                    </small>
                                    @if($message->is_suspicious && $message->suspicious_keywords)
                                    <small class="text-danger">
                                        <i class="fas fa-search me-1"></i>
                                        Mots-clés: {{ $message->suspicious_keywords }}
                                    </small>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="btn-group-vertical w-100">
                                    @if($message->moderation_status != 'approved')
                                    <form action="{{ route('admin.messages.approve', $message) }}" method="POST" class="d-inline w-100 mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-custom w-100"
                                                onclick="return confirm('Approuver ce message ? Il sera visible pour le destinataire.')">
                                            <i class="fas fa-check me-2"></i>Approuver
                                        </button>
                                    </form>
                                    @endif

                                    @if(!$message->is_suspicious)
                                    <form action="{{ route('admin.messages.approve', $message) }}" method="POST" class="d-inline w-100 mb-2">
                                        @csrf
                                        <input type="hidden" name="mark_suspicious" value="true">
                                        <button type="submit" class="btn btn-warning btn-custom w-100"
                                                onclick="return confirm('Marquer ce message comme suspect ?')">
                                            <i class="fas fa-exclamation-triangle me-2"></i>Marquer Suspect
                                        </button>
                                    </form>
                                    @endif

                                    <form action="{{ route('admin.messages.delete', $message) }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-custom w-100"
                                                onclick="return confirm('Supprimer définitivement ce message ?')">
                                            <i class="fas fa-trash me-2"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">Aucun message à modérer</h3>
                        <p class="text-muted mb-4">
                            @if(request('filter') == 'pending')
                                Aucun message en attente de modération.
                            @elseif(request('filter') == 'suspicious')
                                Aucun message suspect détecté.
                            @elseif(request('filter') == 'approved')
                                Aucun message approuvé.
                            @elseif(request('filter') == 'today')
                                Aucun message aujourd'hui.
                            @else
                                Aucun message trouvé.
                            @endif
                        </p>
                        <a href="{{ route('admin.message-moderation') }}" class="btn btn-outline-warning">
                            <i class="fas fa-undo me-2"></i>Réinitialiser les filtres
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($messages->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-5">
                    <div class="text-muted">
                        Affichage de {{ $messages->firstItem() }} à {{ $messages->lastItem() }} sur {{ $messages->total() }} messages
                    </div>
                    <nav aria-label="Pagination">
                        <ul class="pagination">
                            {{ $messages->links() }}
                        </ul>
                    </nav>
                </div>
            @endif

            <!-- Panneau d'information modération -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Guide de Modération</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Messages suspects :</strong> Contenu médical urgent, demandes étranges</li>
                                    <li><strong>À approuver :</strong> Communications normales entre  médecins et administrateurs</li>
                                    <li><strong>À supprimer :</strong> Spam, contenu inapproprié, publicité</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Détection automatique :</strong> Mots-clés médicaux urgents</li>
                                    <li><strong>Transparence :</strong> Les utilisateurs sont informés des modérations</li>
                                    <li><strong>Historique :</strong> Toutes les actions sont enregistrées</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Modération des communications</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation des cartes message
        document.addEventListener('DOMContentLoaded', function() {
            const messageCards = document.querySelectorAll('.message-card');
            messageCards.forEach((card, index) => {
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

        // Confirmation pour les actions de modération
        function confirmModeration(action, messageId) {
            const messages = {
                'approve': 'Approuver ce message ? Il sera visible pour le destinataire.',
                'suspect': 'Marquer ce message comme suspect ? Il sera examiné plus attentivement.',
                'delete': 'Supprimer définitivement ce message ? Cette action est irréversible !'
            };
            
            return confirm(messages[action] || 'Confirmer cette action ?');
        }

        // Auto-refresh pour les nouveaux messages
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                window.location.reload();
            }
        }, 60000); // Refresh toutes les minutes
    </script>
</body>
</html>