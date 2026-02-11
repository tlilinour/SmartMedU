<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie - SmartMedU</title>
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
        .messages-section {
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
            cursor: pointer;
        }
        .message-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .message-card.unread {
            background: #f0f8ff;
            border-left: 4px solid #007bff;
        }
        .nav-tabs-custom {
            border-bottom: 2px solid #dee2e6;
        }
        .nav-tabs-custom .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 1rem 1.5rem;
        }
        .nav-tabs-custom .nav-link.active {
            color: #0d6efd;
            border-bottom: 3px solid #0d6efd;
            background: transparent;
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
            .messages-section {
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
        <h3 class="ms-3">SmartMedU - Messagerie</h3>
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
        <section class="messages-section shadow-sm">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="mb-0">Boîte de réception</h1>
                        <a href="{{ route('student.messages.create') }}" class="btn btn-primary btn-custom btn-primary-custom">
                            Nouveau Message
                        </a>
                    </div>
                </div>
            </div>

            <!-- Onglets -->
            <ul class="nav nav-tabs-custom mb-4" id="messagesTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="received-tab" data-bs-toggle="tab" data-bs-target="#received" type="button" role="tab">
                        Messages reçus ({{ $messages->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sent-tab" data-bs-toggle="tab" data-bs-target="#sent" type="button" role="tab">
                        Messages envoyés ({{ $sentMessages->count() }})
                    </button>
                </li>
            </ul>

            <!-- Contenu des onglets -->
            <div class="tab-content" id="messagesTabContent">
                <!-- Messages reçus -->
                <div class="tab-pane fade show active" id="received" role="tabpanel">
                    @forelse($messages as $message)
                        <a href="{{ route('student.messages.show', $message) }}" class="text-decoration-none">
                            <div class="message-card {{ !$message->is_read ? 'unread' : '' }}">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            <h5 class="mb-0 me-3">{{ $message->sender->name }}</h5>
                                            @if(!$message->is_read)
                                                <span class="badge bg-primary">Nouveau</span>
                                            @endif
                                        </div>
                                        <h6 class="text-primary mb-2">{{ $message->subject }}</h6>
                                        <p class="text-muted mb-0">{{ Str::limit($message->content, 120) }}</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <small class="text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</small>
                                        <form action="{{ route('student.messages.delete', $message) }}" method="POST" class="mt-2" onclick="event.stopPropagation()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce message ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#6c757d" viewBox="0 0 24 24">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-muted">Aucun message</h3>
                            <p class="text-muted">Vous n'avez aucun message pour le moment.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Messages envoyés -->
                <div class="tab-pane fade" id="sent" role="tabpanel">
                    @forelse($sentMessages as $message)
                        <div class="message-card">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p class="text-muted mb-2">À : <strong>{{ $message->receiver->name }}</strong></p>
                                    <h6 class="text-primary mb-2">{{ $message->subject }}</h6>
                                    <p class="text-muted mb-0">{{ Str::limit($message->content, 120) }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <small class="text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</small>
                                    <form action="{{ route('student.messages.delete', $message) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce message ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <p class="text-muted">Aucun message envoyé.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>