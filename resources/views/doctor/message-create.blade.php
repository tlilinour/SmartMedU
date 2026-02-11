<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Message - SmartMedU</title>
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
        .message-form-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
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
        .recipient-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .recipient-card:hover {
            background: #e9ecef;
            border-color: #0d6efd;
        }
        .recipient-card.selected {
            background: #0d6efd;
            color: white;
            border-color: #0b5ed7;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .message-form-card {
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
                    <i class="fas fa-paper-plane me-2"></i>Nouveau Message
                </h1>
                <a href="{{ route('doctor.messages') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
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

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="message-form-card">
                <form action="{{ route('doctor.messages.send') }}" method="POST">
                    @csrf
<input type="hidden" name="receiver_id" id="receiver_id" value="">
                    <!-- Sélection du destinataire -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-users me-2"></i>Sélectionner le destinataire
                            </h5>
                            
                            <!-- Patients (Étudiants) -->
                            @if($patients->count() > 0)
                                <div class="mb-4">
                                    <h6 class="text-success mb-3">
                                        <i class="fas fa-user-graduate me-2"></i>Mes Patients (Étudiants)
                                    </h6>
                                    <div class="row">
    @foreach($patients as $patient)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="recipient-card" 
                 onclick="selectRecipient({{ $patient->id }}, '{{ $patient->name }}')"
                 data-recipient-id="{{ $patient->id }}" 
                 data-recipient-name="{{ $patient->name }}">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-circle fa-2x text-muted"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">{{ $patient->name }}</h6>
                        <small class="text-muted">{{ $patient->email }}</small>
                        <br>
                        <small class="text-info">
                            <i class="fas fa-user me-1"></i>
                            Étudiant
                        </small>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
                                </div>
                            @endif

                            <!-- Administrateurs -->
                            @if($admins->count() > 0)
                                <div class="mb-4">
                                    <h6 class="text-warning mb-3">
                                        <i class="fas fa-user-shield me-2"></i>Administration
                                    </h6>
                                    <div class="row">
                                        @foreach($admins as $admin)
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="recipient-card" onclick="selectRecipient({{ $admin->id }}, '{{ $admin->name }}')">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="fas fa-user-tie fa-2x text-warning"></i>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <h6 class="mb-1">{{ $admin->name }}</h6>
                                                            <small class="text-muted">{{ $admin->email }}</small>
                                                            <br>
                                                            <small class="text-success">
                                                                <i class="fas fa-shield-alt me-1"></i>
                                                                Administrateur
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Champ caché pour le destinataire sélectionné -->
                      
                            
                            <!-- Affichage du destinataire sélectionné -->
                            <div id="selectedRecipient" class="alert alert-info d-none">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Destinataire sélectionné :</strong>
                                <span id="selectedRecipientName"></span>
                            </div>

                            @if($patients->count() == 0 && $admins->count() == 0)
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Aucun destinataire disponible pour le moment.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Sujet du message -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="subject" class="form-label">
                                <i class="fas fa-tag me-2"></i><strong>Sujet du message</strong>
                            </label>
                            <input type="text" class="form-control form-control-lg" id="subject" name="subject" 
                                   placeholder="Ex: Résultats de consultation, Question administrative, etc." 
                                   value="{{ old('subject') }}" required>
                            <div class="form-text">Soyez clair et concis dans le sujet de votre message.</div>
                        </div>
                    </div>

                    <!-- Contenu du message -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="content" class="form-label">
                                <i class="fas fa-edit me-2"></i><strong>Message</strong>
                            </label>
                            <textarea class="form-control" id="content" name="content" rows="10" 
                                      placeholder="Rédigez votre message ici..." required>{{ old('content') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Votre message doit être professionnel et clair.
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('doctor.messages') }}" class="btn btn-outline-secondary btn-custom">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-success-custom btn-custom" id="sendButton" >
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Conseils d'écriture -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-light border">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-lightbulb me-2"></i>Conseils pour un message efficace
                        </h6>
                        <ul class="mb-0">
                            <li><strong>Sujet clair</strong> : Résumez l'objet de votre message</li>
                            <li><strong>Message structuré</strong> : Utilisez des paragraphes pour plus de clarté</li>
                            <li><strong>Ton professionnel</strong> : Restez courtois et professionnel</li>
                            <li><strong>Informations précises</strong> : Fournissez tous les détails nécessaires</li>
                            <li><strong>Relisez-vous</strong> : Vérifiez l'orthographe avant d'envoyer</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // SOLUTION TRÈS SIMPLE
    function selectRecipient(recipientId, recipientName) {
        // 1. Mettre en vert la carte sélectionnée
        document.querySelectorAll('.recipient-card').forEach(card => {
            card.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
        
        // 2. SAUVEGARDER l'ID du destinataire
        document.getElementById('receiver_id').value = recipientId;
        
        // 3. Afficher le nom du destinataire
        document.getElementById('selectedRecipientName').textContent = recipientName;
        document.getElementById('selectedRecipient').classList.remove('d-none');
        
        // 4. Activer le bouton Envoyer
        document.getElementById('sendButton').disabled = false;
    }
</script>
</body>
</html>