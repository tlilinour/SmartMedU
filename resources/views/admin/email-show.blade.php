<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message - {{ $email->subject }} - SmartMedU Admin</title>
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
        .email-content { background: #f8f9fa; padding: 30px; border-radius: 10px; border-left: 4px solid #dc3545; }
        .reply-section { background: #fff3cd; padding: 20px; border-radius: 10px; margin-top: 30px; }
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
                <h1 class="text-center mb-0">Détails du Message</h1>
                <a href="{{ route('admin.emails') }}" class="btn btn-outline-secondary btn-custom">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>

            <!-- En-tête du message -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">{{ $email->subject }}</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>De :</strong> {{ $email->sender->name }}</p>
                            <p class="mb-1"><strong>À :</strong> {{ $email->receiver->name }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="mb-1"><strong>Date :</strong> {{ $email->created_at->format('d/m/Y à H:i') }}</p>
                            @if($email->is_read)
                                <span class="badge bg-success">Lu</span>
                            @else
                                <span class="badge bg-warning">Non lu</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu du message -->
            <div class="email-content mb-4">
                <div class="message-body">
                    {!! nl2br(e($email->message)) !!}
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    @if($email->from_user_id === Auth::id())
                        <form action="{{ route('admin.emails.delete', $email) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-custom" 
                                    onclick="return confirm('Supprimer cet email ?')">
                                <i class="fas fa-trash me-2"></i>Supprimer
                            </button>
                        </form>
                    @endif
                </div>
                <div>
                    <a href="{{ route('admin.emails.create') }}?reply_to={{ $email->id }}" class="btn btn-danger-custom btn-custom">
                        <i class="fas fa-reply me-2"></i>Répondre
                    </a>
                </div>
            </div>

            <!-- Réponses -->
            @if($email->replies->count() > 0)
                <div class="replies-section">
                    <h4 class="mb-3"><i class="fas fa-reply me-2"></i>Réponses ({{ $email->replies->count() }})</h4>
                    @foreach($email->replies as $reply)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <strong>{{ $reply->sender->name }}</strong>
                                    <small class="text-muted">{{ $reply->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="mb-0">{!! nl2br(e($reply->message)) !!}</p>
                            </div>
                        </div>
                    @endforeach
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