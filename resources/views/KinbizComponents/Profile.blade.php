@extends('base')

@section('title')
    Mon Profil - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .card {
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            background: #fff;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e3e6f0;
            padding: 15px 20px;
        }

        .card-header h5 {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 20px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3949AB;
        }

        .avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3949AB, #2962FF);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            border: 4px solid #3949AB;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 8px 12px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
        }

        .form-control:read-only {
            background-color: #f8f9fa;
            border-color: #e9ecef;
        }

        .btn-file {
            padding: 8px 16px;
            font-size: 0.9rem;
        }

        .preview-image {
            max-width: 100px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            margin-top: 10px;
        }

        .error {
            font-size: 0.875rem;
            margin-top: 5px;
        }

        .form-text {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .btn {
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 16px;
        }

        .phone-input-group {
            display: flex;
            gap: 10px;
        }

        .indicatif-input {
            flex: 0 0 100px;
        }

        .phone-input {
            flex: 1;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 20px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #667eea;
        }

        .profile-info-item {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .info-value {
            color: #6c757d;
        }

        .edit-mode .form-control:read-only {
            background-color: #fff;
            border-color: #667eea;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container pt-5">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ breadcrumb ] start -->
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="text-primary">
                                                    Mon Espace Personnel
                                                </h5>
                                                <p class="text-muted mb-0">Gérez vos informations personnelles et votre mot de passe</p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="{{ url('/') }}">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span class="text-primary">Mon Profil</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Messages de session -->
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <strong>Succès :</strong> {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Attention :</strong> {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <div class="profile-container">
                                <div class="row">
                                    <!-- Colonne gauche - Photo et informations générales -->
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-id-card mr-2"></i>Photo de Profil
                                                </h5>
                                            </div>
                                            <div class="card-body text-center">
                                                @if (auth()->user()->imageUrl)
                                                    <img src="{{ asset('storage/' . auth()->user()->imageUrl) }}" 
                                                         class="profile-avatar mb-3" 
                                                         alt="Photo de profil">
                                                @else
                                                    <div class="avatar-placeholder mb-3">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                                
                                                <div class="mb-3">
                                                    <button type="button" class="btn btn-success btn-file" onclick="triggerFileInput('imageUrl')">
                                                        <i class="fa-solid fa-upload"></i> Changer la photo
                                                    </button>
                                                    <input type="file" name="imageUrl" class="visually-hidden form-control imageUpload"
                                                        id="imageUrl" accept="image/*" />
                                                </div>

                                                <div id="preview_imageUrl" class="mb-3" style="display: none;">
                                                    <!-- Prévisualisation de la nouvelle image -->
                                                </div>

                                                <div class="form-text">
                                                    Formats: JPG, PNG, GIF. Max: 2MB
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Informations de compte -->
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-info-circle mr-2"></i>Informations du Compte
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="profile-info-item">
                                                    <div class="info-label">Statut</div>
                                                    <div class="info-value">
                                                        <span class="badge bg-{{ auth()->user()->statut == 'ACTIF' ? 'success' : 'warning' }}">
                                                            {{ auth()->user()->statut ?? 'INACTIF' }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="profile-info-item">
                                                    <div class="info-label">Membre depuis</div>
                                                    <div class="info-value">
                                                        {{ auth()->user()->created_at->format('d/m/Y') }}
                                                    </div>
                                                </div>

                                                <div class="profile-info-item">
                                                    <div class="info-label">Dernière connexion</div>
                                                    <div class="info-value">
                                                        {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format('d/m/Y H:i') : 'Jamais' }}
                                                    </div>
                                                </div>

                                                <div class="profile-info-item">
                                                    <div class="info-label">Rôle principal</div>
                                                    <div class="info-value">
                                                        {{ auth()->user()->roles->first()->nom_role ?? 'Utilisateur' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Colonne droite - Formulaire d'édition -->
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-user-edit mr-2"></i>Informations Personnelles
                                                </h5>
                                                <button type="button" class="btn btn-outline-primary" onclick="toggleEditMode()" id="editToggleBtn">
                                                    <i class="fas fa-edit mr-2"></i>Modifier
                                                </button>
                                            </div>
                                            <div class="card-body">
                                                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="nom" class="form-label">Nom complet *</label>
                                                                <input type="text" 
                                                                       name="nom" 
                                                                       value="{{ old('nom', auth()->user()->nom) }}" 
                                                                       class="form-control" 
                                                                       id="nom" 
                                                                       required 
                                                                       readonly />

                                                                @error('nom')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="email" class="form-label">Adresse email *</label>
                                                                <input type="email" 
                                                                       name="email" 
                                                                       value="{{ old('email', auth()->user()->email) }}" 
                                                                       class="form-control" 
                                                                       id="email"
                                                                       required 
                                                                       readonly />

                                                                @error('email')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="telephone" class="form-label">Téléphone</label>
                                                                <div class="phone-input-group">
                                                                    <input type="text" 
                                                                           name="indicatif" 
                                                                           value="{{ old('indicatif', auth()->user()->indicatif ?? '+243') }}" 
                                                                           class="form-control indicatif-input" 
                                                                           id="indicatif" 
                                                                           maxlength="5"
                                                                           readonly />
                                                                    <input type="tel" 
                                                                           name="telephone" 
                                                                           value="{{ old('telephone', auth()->user()->telephone ?? '') }}" 
                                                                           class="form-control phone-input" 
                                                                           id="telephone"
                                                                           readonly />
                                                                </div>
                                                                <div class="form-text">Format: +indicatif numéro</div>

                                                                @error('telephone')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="adresse" class="form-label">Adresse postale</label>
                                                                <textarea name="adresse" 
                                                                          class="form-control" 
                                                                          id="adresse" 
                                                                          rows="2"
                                                                          readonly>{{ old('adresse', auth()->user()->adresse ?? '') }}</textarea>

                                                                @error('adresse')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Boutons d'action (cachés par défaut) -->
                                                    <div class="row mt-4" id="formActions" style="display: none;">
                                                        <div class="col-12">
                                                            <div class="d-flex gap-2">
                                                                <button type="button" class="btn btn-secondary" onclick="cancelEdit()">
                                                                    <i class="fas fa-times mr-1"></i> Annuler
                                                                </button>
                                                                <button type="submit" class="btn btn-primary">
                                                                    <i class="fas fa-save mr-1"></i> Enregistrer
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Section Mot de Passe -->
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-lock mr-2"></i>Sécurité du Compte
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <form action="{{ route('user.password.update') }}" method="POST" id="passwordForm">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="current_password" class="form-label">Mot de passe actuel *</label>
                                                                <input type="password" 
                                                                       name="current_password" 
                                                                       class="form-control" 
                                                                       id="current_password"
                                                                       required />

                                                                @error('current_password')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="new_password" class="form-label">Nouveau mot de passe *</label>
                                                                <input type="password" 
                                                                       name="new_password" 
                                                                       class="form-control" 
                                                                       id="new_password"
                                                                       required />
                                                                <div class="form-text">Minimum 8 caractères avec chiffres et lettres</div>

                                                                @error('new_password')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="new_password_confirmation" class="form-label">Confirmer le nouveau mot de passe *</label>
                                                                <input type="password" 
                                                                       name="new_password_confirmation" 
                                                                       class="form-control" 
                                                                       id="new_password_confirmation"
                                                                       required />

                                                                @error('new_password_confirmation')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fas fa-key mr-1"></i> Changer le mot de passe
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let editMode = false;
        let originalData = {};

        function toggleEditMode() {
            editMode = !editMode;
            const form = document.getElementById('profileForm');
            const inputs = form.querySelectorAll('input, textarea');
            const actions = document.getElementById('formActions');
            const editBtn = document.getElementById('editToggleBtn');

            if (editMode) {
                // Sauvegarder les données originales
                inputs.forEach(input => {
                    if (input.name !== '_token' && input.name !== '_method') {
                        originalData[input.name] = input.value;
                    }
                });

                // Activer l'édition
                inputs.forEach(input => {
                    if (input.type !== 'file') {
                        input.readOnly = false;
                    }
                });

                form.classList.add('edit-mode');
                actions.style.display = 'flex';
                editBtn.innerHTML = '<i class="fas fa-eye mr-2"></i>Voir seulement';
                editBtn.classList.remove('btn-outline-primary');
                editBtn.classList.add('btn-outline-secondary');
            } else {
                // Désactiver l'édition
                inputs.forEach(input => {
                    if (input.type !== 'file') {
                        input.readOnly = true;
                    }
                });

                form.classList.remove('edit-mode');
                actions.style.display = 'none';
                editBtn.innerHTML = '<i class="fas fa-edit mr-2"></i>Modifier';
                editBtn.classList.remove('btn-outline-secondary');
                editBtn.classList.add('btn-outline-primary');
            }
        }

        function cancelEdit() {
            // Restaurer les données originales
            const form = document.getElementById('profileForm');
            const inputs = form.querySelectorAll('input, textarea');
            
            inputs.forEach(input => {
                if (originalData[input.name]) {
                    input.value = originalData[input.name];
                }
            });

            toggleEditMode();
        }

        function triggerFileInput(fieldId) {
            const fileInput = document.getElementById(fieldId);
            if (fileInput) {
                fileInput.click();
            }
        }

        // Gestion de l'upload d'image
        document.getElementById('imageUrl').addEventListener('change', function(e) {
            const file = this.files[0];
            const previewContainer = document.getElementById('preview_imageUrl');
            
            if (file) {
                const reader = new FileReader();
                const img = document.createElement('img');

                reader.onload = function(event) {
                    img.src = event.target.result;
                    img.alt = "Nouvelle photo de profil";
                    img.className = 'preview-image';
                    previewContainer.innerHTML = '';
                    previewContainer.appendChild(img);
                    previewContainer.style.display = 'block';
                }

                reader.readAsDataURL(file);

                // Mettre à jour le texte du bouton
                const button = document.querySelector('.btn-file');
                button.innerHTML = `<i class="fa-solid fa-check"></i> ${file.name}`;
                button.classList.remove('btn-success');
                button.classList.add('btn-info');
            }
        });

        // Formatage automatique du téléphone
        document.getElementById('telephone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                let formatted = '';
                if (value.length <= 2) {
                    formatted = value;
                } else if (value.length <= 5) {
                    formatted = value.substring(0, 2) + ' ' + value.substring(2);
                } else {
                    formatted = value.substring(0, 2) + ' ' + value.substring(2, 5) + ' ' + value.substring(5, 9);
                }
                e.target.value = formatted;
            }
        });

        // Validation de l'indicatif
        document.getElementById('indicatif').addEventListener('input', function(e) {
            let value = e.target.value;
            if (!value.startsWith('+')) {
                e.target.value = '+' + value.replace(/[^\d]/g, '');
            } else {
                e.target.value = '+' + value.substring(1).replace(/[^\d]/g, '');
            }
        });

        // Validation de la confirmation du mot de passe
        document.getElementById('new_password_confirmation').addEventListener('input', function(e) {
            const password = document.getElementById('new_password').value;
            const confirmPassword = e.target.value;
            
            if (password !== confirmPassword && password.length > 0) {
                e.target.style.borderColor = '#dc3545';
            } else {
                e.target.style.borderColor = '#28a745';
            }
        });

        // Soumission du formulaire de profil
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            if (editMode) {
                // Le formulaire sera soumis normalement
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        });

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Tous les champs sont en lecture seule au départ
            const form = document.getElementById('profileForm');
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                if (input.type !== 'file') {
                    input.readOnly = true;
                }
            });
        });
    </script>
@endpush