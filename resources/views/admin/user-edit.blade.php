<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="bg-danger text-white p-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h3>SmartMedU - Modification Utilisateur</h3>
                <nav>
                    <a href="{{ route('admin.dashboard') }}" class="text-white me-3">Tableau de Bord</a>
                    <a href="{{ route('admin.users') }}" class="text-white me-3">Utilisateurs</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur : {{ $user->name }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.users.update', $user) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nom complet *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="{{ old('name', $user->name) }}" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="role" class="form-label">Rôle *</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Étudiant</option>
                                        <option value="doctor" {{ $user->role == 'doctor' ? 'selected' : '' }}>Médecin</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Statut *</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Actif</option>
                                        <option value="suspended" {{ $user->status == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                                        <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Champs spécifiques pour les médecins -->
                            <div id="doctor-fields" style="{{ $user->role == 'doctor' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="specialty" class="form-label">Spécialité</label>
                                        <input type="text" class="form-control" id="specialty" name="specialty" 
                                               value="{{ old('specialty', $user->specialty ?? '') }}"
                                               placeholder="Ex: Cardiologie, Généraliste...">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="medical_license" class="form-label">Numéro de licence médicale</label>
                                        <input type="text" class="form-control" id="medical_license" name="medical_license" 
                                               value="{{ old('medical_license', $user->medical_license ?? '') }}"
                                               placeholder="Numéro d'identification">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="bio" class="form-label">Biographie</label>
                                    <textarea class="form-control" id="bio" name="bio" rows="3"
                                              placeholder="Présentation du médecin...">{{ old('bio', $user->bio ?? '') }}</textarea>
                                </div>
                            </div>

                            <!-- Section mot de passe (optionnel) -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Changer le mot de passe (optionnel)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">Nouveau mot de passe</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                   placeholder="Laisser vide pour ne pas changer">
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation" class="form-label">Confirmation</label>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                                   placeholder="Confirmer le nouveau mot de passe">
                                        </div>
                                    </div>
                                    <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères.</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Retour
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-save me-2"></i>Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Afficher/masquer les champs spécifiques aux médecins
        document.getElementById('role').addEventListener('change', function() {
            const doctorFields = document.getElementById('doctor-fields');
            if (this.value === 'doctor') {
                doctorFields.style.display = 'block';
            } else {
                doctorFields.style.display = 'none';
            }
        });
    </script>
</body>
</html>