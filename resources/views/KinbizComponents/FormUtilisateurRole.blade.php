@extends('base')

@section('title')
    {{ isset($utilisateurRole) ? 'Modifier Attribution Rôle' : 'Nouvelle Attribution Rôle' }} - KinBiz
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

        .info-card {
            background: #f8f9fa;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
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
                                                <p class="text-muted mb-0">Interface de gestion des attributions de rôles</p>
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
                                                    <span class="text-primary">{{ isset($utilisateurRole) ? 'Modifier Attribution' : 'Nouvelle Attribution' }}</span>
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
                                                <i class="fas fa-{{ isset($utilisateurRole) ? 'edit' : 'user-plus' }} mr-2"></i>
                                                {{ isset($utilisateurRole) ? 'Modifier l\'Attribution de Rôle' : 'Nouvelle Attribution de Rôle' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ isset($utilisateurRole) ? route('admin.utilisateurRole.update', $utilisateurRole->id) : route('admin.utilisateurRole.store') }}" method="POST">
                                                @csrf
                                                @if (isset($utilisateurRole))
                                                    @method('PUT')
                                                @endif

                                                <div class="row">
                                                    <!-- Colonne de gauche -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="utilisateur_id" class="form-label">Utilisateur *</label>
                                                            <select name="utilisateur_id" id="utilisateur_id" class="form-control" required>
                                                                <option value="">Sélectionnez un utilisateur</option>
                                                                @foreach($utilisateurs as $utilisateur)
                                                                    <option value="{{ $utilisateur->id }}" 
                                                                        {{ old('utilisateur_id', $utilisateurRole->utilisateur_id ?? '') == $utilisateur->id ? 'selected' : '' }}>
                                                                        {{ $utilisateur->nom }} - {{ $utilisateur->email }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="form-text">
                                                                Sélectionnez l'utilisateur à qui attribuer le rôle
                                                            </div>
                                                            @error('utilisateur_id')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="role_id" class="form-label">Rôle *</label>
                                                            <select name="role_id" id="role_id" class="form-control" required>
                                                                <option value="">Sélectionnez un rôle</option>
                                                                @foreach($roles as $role)
                                                                    <option value="{{ $role->id }}" 
                                                                        {{ old('role_id', $utilisateurRole->role_id ?? '') == $role->id ? 'selected' : '' }}
                                                                        data-niveau="{{ $role->niveau_permission }}"
                                                                        data-description="{{ $role->description }}">
                                                                        {{ $role->nom_role }} (Niveau {{ $role->niveau_permission }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="form-text">
                                                                Choisissez le rôle à attribuer à l'utilisateur
                                                            </div>
                                                            @error('role_id')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Colonne de droite -->
                                                    <div class="col-md-6">
                                                        <!-- Informations sur le rôle sélectionné -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Informations du Rôle</label>
                                                            <div class="info-card" id="role-info-display">
                                                                <div class="text-muted">
                                                                    Sélectionnez un rôle pour voir ses détails
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Informations sur l'utilisateur sélectionné -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Informations Utilisateur</label>
                                                            <div class="info-card" id="user-info-display">
                                                                <div class="text-muted">
                                                                    Sélectionnez un utilisateur pour voir ses détails
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Boutons d'action -->
                                                <div class="row mt-4">
                                                    <div class="col-12">
                                                        <div class="d-flex gap-2">
                                                           
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fa-solid fa-{{ isset($utilisateurRole) ? 'save' : 'user-plus' }} mr-1"></i>
                                                                {{ isset($utilisateurRole) ? 'Modifier l\'attribution' : 'Attribuer le rôle' }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Aide à l'attribution -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Guide d'attribution des rôles</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Niveaux de permission :</h6>
                                                    <ul class="small pl-3 mb-3">
                                                        <li><strong>Niveau 5</strong>: Accès complet - Administration système</li>
                                                        <li><strong>Niveau 4</strong>: Accès avancé - Gestion et supervision</li>
                                                        <li><strong>Niveau 3</strong>: Accès étendu - Gestion de département</li>
                                                        <li><strong>Niveau 2</strong>: Accès standard - Opérations quotidiennes</li>
                                                        <li><strong>Niveau 1</strong>: Accès limité - Consultation uniquement</li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Bonnes pratiques :</h6>
                                                    <ul class="small pl-3">
                                                        <li>Un utilisateur peut avoir plusieurs rôles</li>
                                                        <li>Le niveau maximum détermine les accès</li>
                                                        <li>Vérifiez les conflits de permissions</li>
                                                        <li>Documentez les attributions importantes</li>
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
    // Données des utilisateurs (simulées - à remplacer par vos données réelles)
    const utilisateursData = {
        @foreach($utilisateurs as $utilisateur)
        {{ $utilisateur->id }}: {
            nom: "{{ $utilisateur->nom }}",
            email: "{{ $utilisateur->email }}",
            boutique: "{{ $utilisateur->nom_boutique ?? 'Non définie' }}",
            telephone: "{{ $utilisateur->telephone ?? 'Non défini' }}",
            adresse: "{{ $utilisateur->adresse ?? 'Non définie' }}"
        },
        @endforeach
    };

    // Données des rôles (simulées - à remplacer par vos données réelles)
    const rolesData = {
        @foreach($roles as $role)
        {{ $role->id }}: {
            nom: "{{ $role->nom_role }}",
            niveau: {{ $role->niveau_permission }},
            description: "{{ $role->description }}"
        },
        @endforeach
    };

    // Affichage des informations du rôle sélectionné
    document.getElementById('role_id').addEventListener('change', function() {
        const roleId = this.value;
        const display = document.getElementById('role-info-display');
        
        if (roleId && rolesData[roleId]) {
            const role = rolesData[roleId];
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                stars += `<i class="fas fa-star ${i <= role.niveau ? 'text-warning' : 'text-muted'}"></i>`;
            }
            
            display.innerHTML = `
                <div class="mb-2">
                    <strong>${role.nom}</strong>
                    <span class="badge badge-${getCouleurNiveau(role.niveau)} ml-2">Niveau ${role.niveau}</span>
                </div>
                <div class="stars-rating mb-2">
                    ${stars}
                </div>
                <div class="small text-muted">
                    ${role.description}
                </div>
            `;
        } else {
            display.innerHTML = '<div class="text-muted">Sélectionnez un rôle pour voir ses détails</div>';
        }
    });

    // Affichage des informations de l'utilisateur sélectionné
    document.getElementById('utilisateur_id').addEventListener('change', function() {
        const userId = this.value;
        const display = document.getElementById('user-info-display');
        
        if (userId && utilisateursData[userId]) {
            const user = utilisateursData[userId];
            const initiales = user.nom.split(' ').map(n => n[0]).join('').toUpperCase();
            
            display.innerHTML = `
                <div class="user-info">
                    <div class="user-avatar">${initiales}</div>
                    <div>
                        <strong>${user.nom}</strong>
                        <div class="small text-muted">${user.email}</div>
                    </div>
                </div>
                <div class="small">
                    <div><strong>Boutique:</strong> ${user.boutique}</div>
                    <div><strong>Téléphone:</strong> ${user.telephone}</div>
                    <div><strong>Adresse:</strong> ${user.adresse}</div>
                </div>
            `;
        } else {
            display.innerHTML = '<div class="text-muted">Sélectionnez un utilisateur pour voir ses détails</div>';
        }
    });

    // Helper pour la couleur du badge
    function getCouleurNiveau(niveau) {
        const couleurs = {1: 'danger', 2: 'warning', 3: 'info', 4: 'primary', 5: 'success'};
        return couleurs[niveau] || 'secondary';
    }

    // Initialisation au chargement si édition
    @if(isset($utilisateurRole))
        document.addEventListener('DOMContentLoaded', function() {
            // Déclencher les événements change pour pré-remplir les informations
            document.getElementById('utilisateur_id').dispatchEvent(new Event('change'));
            document.getElementById('role_id').dispatchEvent(new Event('change'));
        });
    @endif

    // Initialisation des tooltips
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush