@extends('base')

@section('title')
    Profil Assignation - #{{ $utilisateurRole->id }}
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-header {
            background: #fff;
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #e3e6f0;
            object-fit: cover;
        }

        .profile-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #e3e6f0;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #6c757d;
        }

        .profile-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .badge-custom {
            background: #f8f9fa;
            color: #495057;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            border: 1px solid #e3e6f0;
        }

        .card-profile {
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            background: #fff;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header-profile {
            background: #f8f9fa;
            border-bottom: 1px solid #e3e6f0;
            padding: 15px 20px;
        }

        .card-header-profile h5 {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
            font-size: 1.1rem;
        }

        .info-section {
            padding: 20px;
        }

        .info-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            flex: 0 0 200px;
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }

        .info-value {
            flex: 1;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .role-badge {
            background: #e9ecef;
            color: #495057;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-right: 8px;
            margin-bottom: 8px;
            display: inline-block;
            border: 1px solid #dee2e6;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-profile {
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            border: 1px solid #dee2e6;
        }

        .user-role-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .user-role-link:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {

            .profile-avatar,
            .profile-avatar-placeholder {
                width: 80px;
                height: 80px;
            }

            .info-item {
                flex-direction: column;
                gap: 5px;
            }

            .info-label {
                flex: none;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-profile {
                width: 100%;
                max-width: 250px;
            }
        }

        .text-muted {
            color: #6c757d !important;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container p-5">
        <div class="pcoded-wrapper">
            <div class="pcoded-content ">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- En-tête simplifié -->
                            <div class="page-header pt-5">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="text-primary pt-4">
                                                    <i class="fas fa-link mr-2"></i>Profil Assignation
                                                </h5>
                                                <p class="text-muted mb-0">Détails de l'assignation utilisateur-rôle</p>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}">Gestion des
                                                        Assignations</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span>Assignation #{{ $utilisateurRole->id }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- En-tête du profil -->
                            <div class="profile-container">
                                <div class="profile-header">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <div class="profile-avatar-placeholder">
                                                <i class="fas fa-link"></i>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h1 class="h3 mb-2">Assignation Utilisateur-Rôle</h1>
                                            <p class="mb-3 text-muted">Liaison entre utilisateur et rôle système</p>
                                            <div class="profile-badges">
                                                <span class="badge-custom">
                                                    <i class="fas fa-id-badge mr-1"></i>ID #{{ $utilisateurRole->id }}
                                                </span>
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </span>
                                                <span class="badge-custom">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    @if ($utilisateurRole->created_at)
                                                        Créée le {{ $utilisateurRole->created_at->format('d/m/Y') }}
                                                    @else
                                                        Date de création non disponible
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="d-flex gap-2">
                                                @if (isset($utilisateurRole) && $utilisateurRole->id)
                                                    <a href="{{ route('admin.utilisateurRole.edit', ['id' => $utilisateurRole->id]) }}"
                                                        class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit mr-1"></i>Modifier
                                                    </a>
                                                @else
                                                    <button class="btn btn-warning btn-sm" disabled>
                                                        <i class="fas fa-edit mr-1"></i>Modifier
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations de l'assignation - Pleine largeur -->
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-info-circle mr-2"></i>Informations de l'Assignation
                                                </h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">ID Assignation</div>
                                                    <div class="info-value">#{{ $utilisateurRole->id }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Statut</div>
                                                    <div class="info-value">
                                                        <span class="badge badge-success">Active</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations Utilisateur -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-user mr-2"></i>Informations Utilisateur</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">ID Utilisateur</div>
                                                    <div class="info-value">#{{ $utilisateurRole->utilisateur_id }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Nom Complet</div>
                                                    <div class="info-value">
                                                        @if ($utilisateurRole->utilisateur)
                                                            <a href="{{ route('admin.utilisateurInfo.show', $utilisateurRole->utilisateur_id) }}"
                                                                class="user-role-link">
                                                                {{ $utilisateurRole->utilisateur->nom ?? 'N/A' }}
                                                            </a>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Email</div>
                                                    <div class="info-value">
                                                        {{ $utilisateurRole->utilisateur->email ?? 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informations Rôle -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-user-tag mr-2"></i>Informations Rôle</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">ID Rôle</div>
                                                    <div class="info-value">#{{ $utilisateurRole->role_id }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Nom du Rôle</div>
                                                    <div class="info-value">
                                                        @if ($utilisateurRole->role)
                                                            <a href="{{ route('admin.roles.show', $utilisateurRole->role_id) }}"
                                                                class="user-role-link">
                                                                {{ $utilisateurRole->role->nom_role ?? 'N/A' }}
                                                            </a>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Description</div>
                                                    <div class="info-value">
                                                        {{ $utilisateurRole->role->description ?? 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations système - Pleine largeur -->
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-cogs mr-2"></i>Informations Système</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Date de création</div>
                                                    <div class="info-value">
                                                        @if ($utilisateurRole->created_at)
                                                            {{ $utilisateurRole->created_at->format('d/m/Y à H:i') }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Dernière modification</div>
                                                    <div class="info-value">
                                                        @if ($utilisateurRole->updated_at)
                                                            {{ $utilisateurRole->updated_at->format('d/m/Y à H:i') }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="card-profile">
                                            <div class="info-section text-center">
                                                <div class="action-buttons">
                                                  
                                                    <a href="{{ route('admin.system.dashboard') }}"
                                                        class="btn btn-primary btn-profile">
                                                        <i class="fas fa-tachometer-alt mr-2"></i>Tableau de Bord
                                                    </a>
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
        $(document).ready(function() {
            // Tooltips basiques
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
