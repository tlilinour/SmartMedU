<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie - SmartMedU</title>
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
        .message-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }
        .message-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .message-card.unread {
            border-left: 4px solid #198754;
            background: #f8fff9;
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
        .message-meta {
            color: #6c757d;
            font-size: 0.875rem;
        }
        .message-preview {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #0d6efd;
            margin: 10px 0;
        }
        .action-buttons {
            opacity: 1;
            transition: opacity 0.3s ease;
        }
        .message-card:hover .action-buttons {
            opacity: 1;
        }
        .badge-unread {
            background: #dc3545;
            color: white;
        }
        .nav-tabs .nav-link.active {
            background: #0d6efd;
            color: white;
            border: none;
        }
        .nav-tabs .nav-link {
            color: #0d6efd;
            border: 1px solid #dee2e6;
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .message-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3"><i class="fas fa-user-md me-2"></i>SmartMedU - Espace Médecin</h3>
        <nav class="me-3">
            <a href="{{ route('doctor.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-home me-1"></i>Tableau de Bord
            </a>
            <a href="{{ route('doctor.messages') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-envelope me-1"></i>Messagerie
            </a>
            <a href="{{ route('doctor.consultations') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-stethoscope me-1"></i>Consultations
            </a>
            <a href="{{ route('doctor.medical-reports') }}" class="text-white me-3 text-decoration-none fw-bold">
                <i class="fas fa-file-medical me-1"></i>Rapports
            </a>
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
                <h1 class="text-center mb-0">
                    <i class="fas fa-envelope me-2"></i>Messagerie
                    @if($unreadCount > 0)
                        <span class="badge bg-danger ms-2">{{ $unreadCount }} non lu(s)</span>
                    @endif
                </h1>
                <a href="{{ route('doctor.messages.create') }}" class="btn btn-primary-custom btn-custom">
                    <i class="fas fa-paper-plane me-2"></i>Nouveau Message
                </a>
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

            <!-- Onglets -->
            <ul class="nav nav-tabs mb-4" id="messagesTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="received-tab" data-bs-toggle="tab" data-bs-target="#received" type="button" role="tab">
                        <i class="fas fa-inbox me-1"></i>Messages Reçus
                        @if($unreadCount > 0)
                            <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab">
                        <i class="fas fa-paper-plane me-1"></i>Messages Envoyés
                    </button>
                </li>
            </ul>

            <!-- Contenu des onglets -->
            <div class="tab-content" id="messagesTabContent">
                <!-- Messages reçus -->
                <div class="tab-pane fade show active" id="received" role="tabpanel">
                    @if($receivedMessages->count() > 0)
                        <div class="messages-list">
                            @foreach($receivedMessages as $message)
                                <div class="message-card {{ !$message->is_read ? 'unread' : '' }}">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <div class="d-flex align-items-center mb-2">
                                                <h5 class="text-dark mb-0 me-3">
                                                    <i class="fas fa-user me-1"></i>{{ $message->sender_name }}
                                                </h5>
                                                @if(!$message->is_read)
                                                    <span class="badge badge-unread">
                                                        <i class="fas fa-circle me-1"></i>Non lu
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-check me-1"></i>Lu
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <h6 class="text-primary mb-2">{{ $message->subject }}</h6>
                                            
                                            <div class="message-preview">
                                                <p class="mb-0">{{ Str::limit($message->content, 200) }}</p>
                                            </div>
                                            
                                            <p class="message-meta mb-0 mt-2">
                                                <i class="fas fa-clock me-1"></i>
                                                Reçu le {{ \Carbon\Carbon::parse($message->created_at)->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                        
                                        <div class="col-md-4 text-end">
                                            <div class="action-buttons">
                                                <button class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-reply me-1"></i>Répondre
                                                </button>
                                                <button class="btn btn-outline-secondary btn-sm ms-2">
                                                    <i class="fas fa-archive me-1"></i>Archiver
                                                </button>
                                            </div>
                                            
                                            @if(!$message->is_read)
                                                <div class="mt-3">
                                                    <small class="text-success">
                                                        <i class="fas fa-exclamation-circle me-1"></i>
                                                        Nouveau message
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $receivedMessages->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h3 class="text-muted mb-3">Aucun message reçu</h3>
                            <p class="text-muted mb-4">
                                Vous n'avez aucun message dans votre boîte de réception.<br>
                                Les messages de vos patients et de l'administration apparaîtront ici.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Messages envoyés -->
                <div class="tab-pane fade" id="sent" role="tabpanel">
                    @if($sentMessages->count() > 0)
                        <div class="messages-list">
                            @foreach($sentMessages as $message)
                                <div class="message-card">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <div class="d-flex align-items-center mb-2">
                                                <h5 class="text-dark mb-0 me-3">
                                                    <i class="fas fa-user me-1"></i>À : {{ $message->receiver_name }}
                                                </h5>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-paper-plane me-1"></i>Envoyé
                                                </span>
                                            </div>
                                            
                                            <h6 class="text-primary mb-2">{{ $message->subject }}</h6>
                                            
                                            <div class="message-preview">
                                                <p class="mb-0">{{ Str::limit($message->content, 200) }}</p>
                                            </div>
                                            
                                            <p class="message-meta mb-0 mt-2">
                                                <i class="fas fa-clock me-1"></i>
                                                Envoyé le {{ \Carbon\Carbon::parse($message->created_at)->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                        
                                        <div class="col-md-4 text-end">
                                            <div class="action-buttons">
                                                <span class="badge {{ $message->is_read ? 'bg-success' : 'bg-warning' }}">
                                                    @if($message->is_read)
                                                        <i class="fas fa-check me-1"></i>Lu
                                                    @else
                                                        <i class="fas fa-clock me-1"></i>Non lu
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $sentMessages->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <h3 class="text-muted mb-3">Aucun message envoyé</h3>
                            <p class="text-muted mb-4">
                                Vous n'avez envoyé aucun message pour le moment.<br>
                                Utilisez le bouton "Nouveau Message" pour communiquer avec vos patients ou l'administration.
                            </p>
                            <a href="{{ route('doctor.messages.create') }}" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer votre premier message
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation pour les cartes de message
        document.addEventListener('DOMContentLoaded', function() {
            const messageCards = document.querySelectorAll('.message-card');
            messageCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Gestion des onglets
            const triggerTabList = [].slice.call(document.querySelectorAll('#messagesTab button'));
            triggerTabList.forEach(function (triggerEl) {
                var tabTrigger = new bootstrap.Tab(triggerEl);
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });
        });
    </script>
</body>
</html>