@extends('base')

@section('title')
    {{ isset($role) ? 'Modifier Rôle - ' . $role->nom_role : 'Nouveau Rôle' }} - KinBiz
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

        .stars-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }

        .niveau-permission-display {
            background: #f8f9fa;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .badge-niveau {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 4px;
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
                                                <p class="text-muted mb-0">Interface de gestion centralisée des rôles et permissions</p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}" class="text-muted">Administration Système</a>
                                                </li>
                                                
                                                <li class="breadcrumb-item">
                                                    <span class="text-primary">{{ isset($role) ? 'Modifier Rôle' : 'Nouveau Rôle' }}</span>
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
                                                <i class="fas fa-{{ isset($role) ? 'edit' : 'user-tag' }} mr-2"></i>
                                                {{ isset($role) ? 'Modifier le Rôle' : 'Créer un Nouveau Rôle' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ isset($role) ? route('admin.roles.update', $role->id) : route('admin.roles.store') }}" method="POST">
                                                @csrf
                                                @if (isset($role))
                                                    @method('PUT')
                                                @endif

                                                <div class="row">
                                                    <!-- Colonne de gauche -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="nom_role" class="form-label">Nom du rôle *</label>
                                                            <input type="text" 
                                                                placeholder="Ex: Superviseur des ventes, Gérant stock..." 
                                                                name="nom_role" 
                                                                value="{{ old('nom_role', $role->nom_role ?? '') }}" 
                                                                class="form-control" 
                                                                id="nom_role" 
                                                                required 
                                                                onblur="detecterNiveauPermission()" />
                                                            
                                                            <div class="form-text">
                                                                Le système détectera automatiquement le niveau de permission. 
                                                                Utilisez des termes comme "Admin", "Gérant", "Vendeur", etc.
                                                            </div>

                                                            @error('nom_role')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description</label>
                                                            <textarea placeholder="Description du rôle..." 
                                                                name="description" 
                                                                class="form-control" 
                                                                id="description" 
                                                                rows="3">{{ old('description', $role->description ?? '') }}</textarea>
                                                            
                                                            @error('description')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Colonne de droite -->
                                                    <div class="col-md-6">
                                                        <!-- Niveau de permission détecté automatiquement -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Niveau de permissions détecté</label>
                                                            <div class="niveau-permission-display" id="niveau-permission-display">
                                                                <div class="stars-rating" id="stars-display">
                                                                    <!-- Étoiles dynamiques -->
                                                                    <span class="text-muted">Saisissez un nom de rôle pour détecter le niveau</span>
                                                                </div>
                                                                <div id="description-permissions" class="text-muted small">
                                                                    <!-- Description dynamique -->
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Champ caché pour le niveau -->
                                                            <input type="hidden" name="niveau_permission" id="niveau_permission" 
                                                                value="{{ old('niveau_permission', $role->niveau_permission ?? '') }}">
                                                        </div>

                                                        <!-- Override manuel si nécessaire -->
                                                        <div class="mb-3">
                                                            <label for="niveau_manuel" class="form-label">Niveau personnalisé (optionnel)</label>
                                                            <select class="form-control" id="niveau_manuel" onchange="appliquerNiveauManuel()">
                                                                <option value="">Détection automatique</option>
                                                                <option value="1">⭐ 1 étoile - Accès limité</option>
                                                                <option value="2">⭐⭐ 2 étoiles - Accès standard</option>
                                                                <option value="3">⭐⭐⭐ 3 étoiles - Accès étendu</option>
                                                                <option value="4">⭐⭐⭐⭐ 4 étoiles - Accès avancé</option>
                                                                <option value="5">⭐⭐⭐⭐⭐ 5 étoiles - Accès complet</option>
                                                            </select>
                                                            <div class="form-text">
                                                                Utilisez ce champ pour override la détection automatique si nécessaire
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Boutons d'action -->
                                                <div class="row mt-4">
                                                    <div class="col-12">
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.system.dashboard') }}" class="btn btn-secondary">
                                                                <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                                                            </a>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fa-solid fa-{{ isset($role) ? 'save' : 'plus' }} mr-1"></i>
                                                                {{ isset($role) ? 'Modifier le rôle' : 'Créer le rôle' }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Aide à la création -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Aide à la création</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Mots-clés de détection :</h6>
                                                    <ul class="small pl-3 mb-3">
                                                        <li><strong>Niveau 5</strong>: admin, directeur, propriétaire</li>
                                                        <li><strong>Niveau 4</strong>: gérant, manager, superviseur</li>
                                                        <li><strong>Niveau 3</strong>: commercial, responsable, technicien</li>
                                                        <li><strong>Niveau 2</strong>: vendeur, caissier, assistant</li>
                                                        <li><strong>Niveau 1</strong>: stagiaire, apprenti, temporaire</li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Exemples :</h6>
                                                    <ul class="small pl-3">
                                                        <li>"Gérant boutique" → Niveau 4</li>
                                                        <li>"Vendeur senior" → Niveau 3</li>
                                                        <li>"Assistant commercial" → Niveau 2</li>
                                                        <li>"Admin système" → Niveau 5</li>
                                                    </ul>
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
    </div>
@endsection

@push('scripts')
    <script>
        // Détection automatique du niveau de permission
        function detecterNiveauPermission() {
            const nomRole = document.getElementById('nom_role').value;
            
            if (!nomRole) {
                resetAffichageNiveau();
                return;
            }
            
            // Simulation de la détection (remplacez par votre appel API)
            const niveauDetecte = detecterNiveauParNom(nomRole);
            afficherNiveauPermission(niveauDetecte);
        }
        
        // Fonction de détection basée sur le nom du rôle
        function detecterNiveauParNom(nomRole) {
            const nomLower = nomRole.toLowerCase();
            
            if (nomLower.includes('admin') || nomLower.includes('directeur') || nomLower.includes('propriétaire') || nomLower.includes('superadmin')) {
                return {
                    niveau_permission: 5,
                    description: 'Accès complet - Administration système complète'
                };
            } else if (nomLower.includes('gérant') || nomLower.includes('manager') || nomLower.includes('superviseur') || nomLower.includes('chef')) {
                return {
                    niveau_permission: 4,
                    description: 'Accès avancé - Supervision et gestion d\'équipe'
                };
            } else if (nomLower.includes('commercial') || nomLower.includes('responsable') || nomLower.includes('technicien') || nomLower.includes('senior')) {
                return {
                    niveau_permission: 3,
                    description: 'Accès étendu - Gestion de département'
                };
            } else if (nomLower.includes('vendeur') || nomLower.includes('caissier') || nomLower.includes('assistant') || nomLower.includes('opérateur')) {
                return {
                    niveau_permission: 2,
                    description: 'Accès standard - Opérations quotidiennes'
                };
            } else {
                return {
                    niveau_permission: 1,
                    description: 'Accès limité - Consultation basique uniquement'
                };
            }
        }
        
        // Affichage du niveau détecté
        function afficherNiveauPermission(data) {
            const niveau = data.niveau_permission;
            const description = data.description;
            
            // Mettre à jour les étoiles
            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                starsHtml += `<i class="fas fa-star ${i <= niveau ? 'text-warning' : 'text-muted'}"></i>`;
            }
            starsHtml += ` <span class="badge badge-${getCouleurNiveau(niveau)} ml-2">Niveau ${niveau}</span>`;
            
            document.getElementById('stars-display').innerHTML = starsHtml;
            document.getElementById('description-permissions').textContent = description;
            document.getElementById('niveau_permission').value = niveau;
            
            // Reset le select manuel
            document.getElementById('niveau_manuel').value = '';
        }
        
        // Reset de l'affichage
        function resetAffichageNiveau() {
            document.getElementById('stars-display').innerHTML = '<span class="text-muted">Saisissez un nom de rôle pour détecter le niveau</span>';
            document.getElementById('description-permissions').textContent = '';
            document.getElementById('niveau_permission').value = '';
            document.getElementById('niveau_manuel').value = '';
        }
        
        // Application manuelle du niveau
        function appliquerNiveauManuel() {
            const niveau = document.getElementById('niveau_manuel').value;
            
            if (!niveau) {
                // Si vide, relancer la détection automatique
                detecterNiveauPermission();
                return;
            }
            
            const descriptions = {
                1: 'Accès limité - Consultation basique uniquement',
                2: 'Accès standard - Opérations quotidiennes',
                3: 'Accès étendu - Gestion de département',
                4: 'Accès avancé - Supervision et rapports',
                5: 'Accès complet - Administration système'
            };
            
            afficherNiveauPermission({
                niveau_permission: parseInt(niveau),
                description: descriptions[niveau]
            });
        }
        
        // Helper pour la couleur du badge
        function getCouleurNiveau(niveau) {
            const couleurs = {1: 'danger', 2: 'warning', 3: 'info', 4: 'primary', 5: 'success'};
            return couleurs[niveau] || 'secondary';
        }
        
        // Détection au chargement si édition
        @if(isset($role) && $role->niveau_permission)
            document.addEventListener('DOMContentLoaded', function() {
                afficherNiveauPermission({
                    niveau_permission: {{ $role->niveau_permission }},
                    description: 'Niveau de permission défini manuellement'
                });
            });
        @endif

        // Initialisation des tooltips
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush