<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Rapport Médical - SmartMedU</title>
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
        .patient-info-card {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
        }
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            margin-bottom: 25px;
        }
        .form-section h5 {
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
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
        .btn-secondary-custom {
            background: #6c757d;
            border: none;
        }
        .btn-secondary-custom:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        .info-badge {
            background: #e7f3ff;
            color: #0d6efd;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin: 5px 0;
        }
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        @media (max-width: 768px) {
            .dashboard-section {
                padding: 20px;
            }
            .patient-info-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Modifier Rapport Médical</h3>
        <nav class="me-3">
            <a href="{{ route('doctor.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('doctor.my-appointments') }}" class="text-white me-3 text-decoration-none fw-bold">Mes Rendez-vous</a>
            <a href="{{ route('doctor.medical-reports') }}" class="text-white me-3 text-decoration-none fw-bold">Rapports</a>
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
            <!-- Titre -->
            <div class="text-center mb-5">
                <h1 class="text-primary">
                    <i class="fas fa-file-medical-alt me-2"></i>Modifier le Rapport Médical
                </h1>
                <p class="text-muted">Complétez ou modifiez le compte-rendu de la consultation</p>
            </div>

            <!-- Informations patient -->
            <div class="patient-info-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-3">
                            <i class="fas fa-user-injured me-2"></i>
                            {{ $consultation->student->name ?? 'Patient' }}
                        </h3>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-envelope me-2"></i>
                                    {{ $consultation->student->email ?? 'N/A' }}
                                </p>
                                @if($consultation->student->phone ?? false)
                                <p class="mb-2">
                                    <i class="fas fa-phone me-2"></i>
                                    {{ $consultation->student->phone }}
                                </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-calendar me-2"></i>
                                    Date : {{ \Carbon\Carbon::parse($consultation->consultation_date ?? now())->format('d/m/Y') }}
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Heure : {{ $consultation->consultation_time ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="info-badge">
                            <i class="fas fa-stethoscope me-1"></i>
                            Consultation n°{{ $consultation->id ?? 'N/A' }}
                        </div>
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Erreurs de validation :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulaire -->
            <form action="{{ route('doctor.medical-reports.update', $consultation) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section Diagnostic -->
                <div class="form-section">
                    <h5>
                        <i class="fas fa-diagnoses me-2"></i>
                        <span class="required-field">Diagnostic</span>
                    </h5>
                    <div class="mb-3">
                        <label for="diagnosis" class="form-label fw-bold">
                            Diagnostic principal
                        </label>
                        <textarea class="form-control" id="diagnosis" name="diagnosis" 
                                  rows="4" placeholder="Décrivez le diagnostic établi..." 
                                  required>{{ old('diagnosis', $consultation->diagnosis ?? '') }}</textarea>
                        <div class="form-text">
                            Inclure les observations cliniques, les résultats d'examens, etc.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="symptoms" class="form-label fw-bold">
                            Symptômes présentés
                        </label>
                        <textarea class="form-control" id="symptoms" name="symptoms" 
                                  rows="3" placeholder="Liste des symptômes observés...">{{ old('symptoms', $consultation->symptoms ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Section Traitement -->
                <div class="form-section">
                    <h5>
                        <i class="fas fa-pills me-2"></i>
                        <span class="required-field">Traitement Prescrit</span>
                    </h5>
                    <div class="mb-3">
                        <label for="treatment" class="form-label fw-bold">
                            Traitement recommandé
                        </label>
                        <textarea class="form-control" id="treatment" name="treatment" 
                                  rows="4" placeholder="Détails du traitement prescrit..." 
                                  required>{{ old('treatment', $consultation->treatment ?? '') }}</textarea>
                        <div class="form-text">
                            Médicaments, posologie, durée, et autres recommandations
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="prescription" class="form-label fw-bold">
                            Prescription médicamenteuse
                        </label>
                        <textarea class="form-control" id="prescription" name="prescription" 
                                  rows="3" placeholder="Liste des médicaments prescrits...">{{ old('prescription', $consultation->prescription ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Section Recommandations -->
                <div class="form-section">
                    <h5>
                        <i class="fas fa-hand-holding-medical me-2"></i>
                        Recommandations et Suivi
                    </h5>
                    <div class="mb-3">
                        <label for="recommendations" class="form-label fw-bold">
                            Recommandations générales
                        </label>
                        <textarea class="form-control" id="recommendations" name="recommendations" 
                                  rows="3" placeholder="Conseils pour le patient...">{{ old('recommendations', $consultation->recommendations ?? '') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="follow_up_date" class="form-label fw-bold">
                                Prochain rendez-vous recommandé
                            </label>
                            <input type="date" class="form-control" id="follow_up_date" 
                                   name="follow_up_date" 
                                   value="{{ old('follow_up_date', $consultation->follow_up_date ? \Carbon\Carbon::parse($consultation->follow_up_date)->format('Y-m-d') : '') }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="urgency_level" class="form-label fw-bold">
                                Niveau d'urgence du suivi
                            </label>
                            <select class="form-select" id="urgency_level" name="urgency_level">
                                <option value="low" {{ old('urgency_level', $consultation->urgency_level ?? 'low') == 'low' ? 'selected' : '' }}>
                                    Faible - Suivi standard
                                </option>
                                <option value="medium" {{ old('urgency_level', $consultation->urgency_level ?? 'low') == 'medium' ? 'selected' : '' }}>
                                    Moyen - Suivi rapproché
                                </option>
                                <option value="high" {{ old('urgency_level', $consultation->urgency_level ?? 'low') == 'high' ? 'selected' : '' }}>
                                    Élevé - Suivi urgent
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section Notes -->
                <div class="form-section">
                    <h5>
                        <i class="fas fa-clipboard-list me-2"></i>
                        Notes Complémentaires
                    </h5>
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">
                            Observations supplémentaires
                        </label>
                        <textarea class="form-control" id="notes" name="notes" 
                                  rows="4" placeholder="Notes du médecin, remarques...">{{ old('notes', $consultation->notes ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="allergies" class="form-label fw-bold">
                            Allergies connues
                        </label>
                        <input type="text" class="form-control" id="allergies" 
                               name="allergies" 
                               value="{{ old('allergies', $consultation->allergies ?? '') }}"
                               placeholder="Liste des allergies du patient...">
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="d-flex justify-content-between mt-5">
                    <a href="{{ route('doctor.medical-reports') }}" class="btn btn-secondary-custom btn-custom">
                        <i class="fas fa-arrow-left me-2"></i>Retour aux rapports
                    </a>
                    
                    <div>
                        <button type="submit" class="btn btn-primary-custom btn-custom me-3">
                            <i class="fas fa-save me-2"></i>Enregistrer les modifications
                        </button>
                        
                        <a href="{{ route('doctor.medical-reports.generate', $consultation) }}" 
                           target="_blank"
                           class="btn btn-success btn-custom">
                            <i class="fas fa-file-pdf me-2"></i>Générer PDF
                        </a>
                    </div>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-resize des textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            // Initial resize
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight) + 'px';
        });

        // Date minimum pour le suivi
        document.addEventListener('DOMContentLoaded', function() {
            const followUpDate = document.getElementById('follow_up_date');
            if (followUpDate) {
                const today = new Date().toISOString().split('T')[0];
                followUpDate.min = today;
                
                // Si pas de date définie, mettre 7 jours plus tard par défaut
                if (!followUpDate.value) {
                    const nextWeek = new Date();
                    nextWeek.setDate(nextWeek.getDate() + 7);
                    followUpDate.value = nextWeek.toISOString().split('T')[0];
                }
            }
        });

        // Confirmation avant enregistrement
        document.querySelector('form').addEventListener('submit', function(e) {
            const diagnosis = document.getElementById('diagnosis').value;
            const treatment = document.getElementById('treatment').value;
            
            if (!diagnosis.trim() || !treatment.trim()) {
                e.preventDefault();
                alert('Veuillez remplir les champs obligatoires (Diagnostic et Traitement)');
                return false;
            }
            
            if (!confirm('Êtes-vous sûr de vouloir enregistrer ces modifications ?')) {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>