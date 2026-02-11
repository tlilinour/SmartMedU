<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message - SmartMedU</title>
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
        .message-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .message-header {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #0d6efd;
        }
        .message-content {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-outline-custom {
            border: 2px solid #0d6efd;
            color: #0d6efd;
        }
        .btn-outline-custom:hover {
            background: #0d6efd;
            color: white;
        }
        .btn-danger-custom {
            background: #dc3545;
            border: none;
            color: white;
        }
        .btn-danger-custom:hover {
            background: #c82333;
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
            .message-section {
                padding: 20px;
            }
            .message-header, .message-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Message</h3>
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
        <section class="message-section shadow-sm">
            <div class="message-header">
                <h1 class="text-primary mb-3">{{ $message->subject }}</h1>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>De :</strong> {{ $message->sender->name }}
                        </p>
                        <p class="mb-0">
                            <strong>Date :</strong> {{ $message->created_at->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-2">
                            <strong>Statut :</strong> 
                            <span class="badge bg-success">Reçu</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="message-content">
                <h4 class="mb-4">Contenu du message :</h4>
                <div class="bg-light p-4 rounded">
                    <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $message->content }}</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('student.messages') }}" class="btn btn-outline-custom btn-custom">
                            ← Retour à la messagerie
                        </a>
                        
                        <form action="{{ route('student.messages.delete', $message) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-custom btn-custom" onclick="return confirm('Supprimer ce message ?')">
                                Supprimer le message
                            </button>
                        </form>
                    </div>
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