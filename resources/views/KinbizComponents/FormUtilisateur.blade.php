@extends('base')

@section('title')
    {{ isset($utilisateur) ? 'Modifier Utilisateur - ' . $utilisateur->nom : 'Nouvel Utilisateur' }} - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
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
                                                    Console d'Administration Système
                                                </h5>
                                                <p class="text-muted mb-0">Interface de gestion centralisée des
                                                    utilisateurs, rôles et permissions système</p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}" class="text-muted">Administration Système</a>
                                                </li>
                                              
                                                <li class="breadcrumb-item">
                                                    <span class="text-primary">{{ isset($utilisateur) ? 'Modifier Utilisateur' : 'Nouvel Utilisateur' }}</span>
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

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">
                                                <i class="fas fa-{{ isset($utilisateur) ? 'edit' : 'user-plus' }} mr-2"></i>
                                                {{ isset($utilisateur) ? 'Modifier l\'Utilisateur' : 'Créer un Nouvel Utilisateur' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <form
                                                action="{{ isset($utilisateur) ? route('admin.utilisateur.update', ['id' => $utilisateur->id]) : route('admin.utilisateur.store') }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @if (isset($utilisateur))
                                                    @method('PUT')
                                                @endif

                                                <!-- SECTION INFORMATIONS PERSONNELLES -->
                                                <h6 class="section-title">
                                                    <i class="fas fa-user mr-2"></i>Informations Personnelles
                                                </h6>

                                                <div class="row">
                                                    <!-- Colonne de gauche -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="nom" class="form-label">Nom complet *</label>
                                                            <input type="text" placeholder="Nom et prénom..." name="nom"
                                                                value="{{ old('nom', $utilisateur->nom ?? '') }}" class="form-control" id="nom" required />

                                                            @error('nom')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="email" class="form-label">Adresse email *</label>
                                                            <input type="email" placeholder="adresse@email.com" name="email"
                                                                value="{{ old('email', $utilisateur->email ?? '') }}" class="form-control" id="email"
                                                                required />

                                                            @error('email')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="telephone" class="form-label">Téléphone</label>
                                                            <div class="phone-input-group">
                                                                <input type="text" 
                                                                    placeholder="+243" 
                                                                    name="indicatif" 
                                                                    value="{{ old('indicatif', $utilisateur->indicatif ?? '+243') }}" 
                                                                    class="form-control indicatif-input" 
                                                                    id="indicatif" 
                                                                    maxlength="5" />
                                                                <input type="tel" 
                                                                    placeholder="XX XXX XXXX" 
                                                                    name="telephone" 
                                                                    value="{{ old('telephone', $utilisateur->telephone ?? '') }}" 
                                                                    class="form-control phone-input" 
                                                                    id="telephone" />
                                                            </div>
                                                            <div class="form-text">Format: +indicatif numéro (ex: +243 81 234 5678)</div>

                                                            @error('telephone')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                            @error('indicatif')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="mot_de_passe" class="form-label">
                                                                Mot de passe {{ isset($utilisateur) ? '' : '*' }}
                                                            </label>
                                                            <input type="password" placeholder="Mot de passe sécurisé..." name="mot_de_passe" class="form-control"
                                                                id="mot_de_passe" {{ isset($utilisateur) ? '' : 'required' }} />

                                                            @if (isset($utilisateur))
                                                                <div class="form-text">Laissez vide pour ne pas modifier le mot de passe</div>
                                                            @else
                                                                <div class="form-text">Minimum 8 caractères avec chiffres et lettres</div>
                                                            @endif

                                                            @error('mot_de_passe')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Colonne de droite -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="confirmation_mot_de_passe" class="form-label">
                                                                Confirmation du mot de passe {{ isset($utilisateur) ? '' : '*' }}
                                                            </label>
                                                            <input type="password" placeholder="Confirmez le mot de passe..." name="confirmation_mot_de_passe" class="form-control"
                                                                id="confirmation_mot_de_passe" {{ isset($utilisateur) ? '' : 'required' }} />

                                                            @error('confirmation_mot_de_passe')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="adresse" class="form-label">Adresse postale</label>
                                                            <textarea placeholder="Adresse complète..." name="adresse" class="form-control" id="adresse" rows="3">{{ old('adresse', $utilisateur->adresse ?? '') }}</textarea>

                                                            @error('adresse')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">Photo de profil</label>
                                                            <div>
                                                                <button type="button" class="btn btn-success btn-file my-1" onclick="triggerFileInput('imageUrl')">
                                                                    <i class="fa-solid fa-upload"></i> Choisir une image
                                                                </button>
                                                                <input type="file" name="imageUrl" class="visually-hidden form-control imageUpload"
                                                                    id="imageUrl" accept="image/*" />

                                                                <div class="form-group d-flex mt-2" id="preview_imageUrl" style="max-width: 100%;">
                                                                    @if (isset($utilisateur) && $utilisateur->imageUrl)
                                                                        <img src="{{ asset('storage/' . $utilisateur->imageUrl) }}" alt="Image actuelle"
                                                                            class="preview-image">
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</div>

                                                            @error('imageUrl')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- SECTION INFORMATIONS PROFESSIONNELLES -->
                                                <h6 class="section-title mt-4">
                                                    <i class="fas fa-briefcase mr-2"></i>Informations Professionnelles
                                                </h6>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="poste" class="form-label">Poste *</label>
                                                            <input type="text" placeholder="Ex: Développeur Web, Chef de projet..." name="poste"
                                                                value="{{ old('poste', $utilisateur->poste ?? '') }}" class="form-control" id="poste" required />

                                                            @error('poste')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="departement" class="form-label">Département *</label>
                                                            <input type="text" placeholder="Ex: IT, RH, Finance..." name="departement"
                                                                value="{{ old('departement', $utilisateur->departement ?? '') }}" class="form-control" id="departement" required />

                                                            @error('departement')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="date_embauche" class="form-label">Date d'embauche *</label>
                                                            <input type="date" name="date_embauche"
                                                                value="{{ old('date_embauche', isset($utilisateur) && $utilisateur->date_embauche ? $utilisateur->date_embauche->format('Y-m-d') : '') }}" 
                                                                class="form-control" id="date_embauche" required />

                                                            @error('date_embauche')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="type_contrat" class="form-label">Type de contrat *</label>
                                                            <select name="type_contrat" class="form-control" id="type_contrat" required>
                                                                <option value="">Sélectionnez un type de contrat</option>
                                                                <option value="CDI" {{ old('type_contrat', $utilisateur->type_contrat ?? '') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                                                <option value="CDD" {{ old('type_contrat', $utilisateur->type_contrat ?? '') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                                                <option value="INTERIM" {{ old('type_contrat', $utilisateur->type_contrat ?? '') == 'INTERIM' ? 'selected' : '' }}>Intérim</option>
                                                                <option value="STAGE" {{ old('type_contrat', $utilisateur->type_contrat ?? '') == 'STAGE' ? 'selected' : '' }}>Stage</option>
                                                            </select>

                                                            @error('type_contrat')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        @if(isset($utilisateur))
                                                        <div class="mb-3">
                                                            <label for="statut" class="form-label">Statut</label>
                                                            <select name="statut" class="form-control" id="statut">
                                                                <option value="ACTIF" {{ old('statut', $utilisateur->statut ?? '') == 'ACTIF' ? 'selected' : '' }}>Actif</option>
                                                                <option value="INACTIF" {{ old('statut', $utilisateur->statut ?? '') == 'INACTIF' ? 'selected' : '' }}>Inactif</option>
                                                                <option value="CONGE" {{ old('statut', $utilisateur->statut ?? '') == 'CONGE' ? 'selected' : '' }}>En congé</option>
                                                            </select>

                                                            @error('statut')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- SECTION RÔLES ET PERMISSIONS -->
                                                @if(isset($roles) && $roles->count() > 0)
                                                <h6 class="section-title mt-4">
                                                    <i class="fas fa-user-shield mr-2"></i>Rôles et Permissions
                                                </h6>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Rôles assignés</label>
                                                            <div class="row">
                                                                @foreach($roles as $role)
                                                                    <div class="col-md-4 mb-2">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox" 
                                                                                name="roles[]" 
                                                                                value="{{ $role->id }}"
                                                                                id="role_{{ $role->id }}"
                                                                                {{ in_array($role->id, old('roles', isset($utilisateur) ? $utilisateur->roles->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                                                                            <label class="form-check-label" for="role_{{ $role->id }}">
                                                                                {{ $role->nom_role }}
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            @error('roles')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif

                                                <!-- Boutons d'action -->
                                                <div class="row mt-4">
                                                    <div class="col-12">
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.system.dashboard') }}" class="btn btn-secondary">
                                                                <i class="fa-solid fa-arrow-left mr-1"></i> Retour
                                                            </a>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fa-solid fa-{{ isset($utilisateur) ? 'save' : 'plus' }} mr-1"></i>
                                                                {{ isset($utilisateur) ? 'Modifier l\'utilisateur' : 'Créer l\'utilisateur' }}
                                                            </button>
                                                        </div>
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
@endsection

@push('scripts')
    <script>
        function triggerFileInput(fieldId) {
            const fileInput = document.getElementById(fieldId);
            if (fileInput) {
                fileInput.click();
            }
        }

        const imageUploads = document.querySelectorAll('.imageUpload');
        imageUploads.forEach(function(imageUpload) {
            imageUpload.addEventListener('change', function(event) {
                event.preventDefault();
                const files = this.files;
                if (files && files.length > 0) {
                    const previewContainer = document.getElementById('preview_' + this.id);
                    previewContainer.innerHTML = '';

                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        if (file) {
                            const reader = new FileReader();
                            const img = document.createElement('img');

                            reader.onload = function(event) {
                                img.src = event.target.result;
                                img.alt = "Prévisualisation de l'image";
                                img.className = 'preview-image';
                                img.style.marginRight = '10px';
                            }

                            reader.readAsDataURL(file);
                            previewContainer.appendChild(img);
                        }
                    }
                }
            });
        });

        // Afficher le nom du fichier sélectionné
        document.getElementById('imageUrl').addEventListener('change', function(e) {
            const fileName = this.files[0]?.name;
            if (fileName) {
                const button = document.querySelector('.btn-file');
                button.innerHTML = `<i class="fa-solid fa-check"></i> ${fileName}`;
                button.classList.remove('btn-success');
                button.classList.add('btn-info');
            }
        });

        // Formatage automatique du numéro de téléphone
        document.getElementById('telephone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                // Format: XX XXX XXXX pour la RDC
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

        // Validation de l'indicatif téléphonique
        document.getElementById('indicatif').addEventListener('input', function(e) {
            let value = e.target.value;
            // Permet seulement + suivi de chiffres
            if (!value.startsWith('+')) {
                e.target.value = '+' + value.replace(/[^\d]/g, '');
            } else {
                e.target.value = '+' + value.substring(1).replace(/[^\d]/g, '');
            }
        });

        // Validation de la confirmation du mot de passe
        document.getElementById('confirmation_mot_de_passe').addEventListener('input', function(e) {
            const password = document.getElementById('mot_de_passe').value;
            const confirmPassword = e.target.value;
            
            if (password !== confirmPassword) {
                e.target.style.borderColor = '#dc3545';
            } else {
                e.target.style.borderColor = '#28a745';
            }
        });

        // Initialisation des tooltips
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });

        // Date d'embauche par défaut = aujourd'hui pour les nouvelles créations
        @if(!isset($utilisateur))
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date_embauche').value = today;
        });
        @endif
    </script>
@endpush