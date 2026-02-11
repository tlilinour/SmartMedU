<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Message - SmartMedU</title>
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
        .form-card {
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
        .btn-primary-custom {
            background: #0d6efd;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .btn-outline-custom {
            border: 2px solid #0d6efd;
            color: #0d6efd;
        }
        .btn-outline-custom:hover {
            background: #0d6efd;
            color: white;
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
            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Nouveau Message</h3>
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
            <h1 class="text-center mb-5">Nouveau Message</h1>
            
            <div class="form-card">
                <form action="{{ route('student.messages.send') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="to_user_id" class="form-label fw-bold">Destinataire</label>
                            <select id="to_user_id" name="to_user_id" required class="form-select form-control-lg">
                                <option value="">Sélectionnez un destinataire</option>
                                <optgroup label="Administrateurs">
                                    @foreach($admins as $admin)
                                        <option value="{{ $admin->id }}">{{ $admin->name }} (Administrateur)</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Médecins">
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">Dr. {{ $doctor->name }} (Médecin)</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="subject" class="form-label fw-bold">Sujet</label>
                            <input type="text" name="subject" id="subject" required 
                                   class="form-control form-control-lg" 
                                   placeholder="Sujet de votre message">
                        </div>

                        <div class="col-12 mb-4">
                            <label for="content" class="form-label fw-bold">Message</label>
                            <textarea name="content" id="content" rows="8" required 
                                      class="form-control" 
                                      placeholder="Tapez votre message ici..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('student.messages') }}" class="btn btn-outline-custom btn-custom">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-primary-custom btn-custom">
                                    Envoyer le message
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>