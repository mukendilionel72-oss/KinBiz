@extends('base')

@section('title')
    Profil Devise - #{{ $devise->id }}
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

        /* Styles spécifiques pour les devises */
        .devise-status-active {
            background-color: #28a745;
            color: white;
        }

        .devise-status-inactive {
            background-color: #dc3545;
            color: white;
        }

        .devise-base {
            background-color: #17a2b8;
            color: white;
        }

        .devise-secondary {
            background-color: #6c757d;
            color: white;
        }

        .taux-change {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #e3e6f0;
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
            <div class="pcoded-content">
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
                                                    <i class="fas fa-money-bill-wave mr-2"></i>Profil Devise
                                                </h5>
                                                <p class="text-muted mb-0">Détails de la configuration de la devise</p>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}">Gestion des Devises</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span>Devise #{{ $devise->id }}</span>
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
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h1 class="h3 mb-2">{{ $devise->nom_devise }} ({{ $devise->code_devise }})</h1>
                                            <p class="mb-3 text-muted">Configuration et paramètres de la devise</p>
                                            <div class="profile-badges">
                                                <span class="badge-custom">
                                                    <i class="fas fa-id-badge mr-1"></i>ID #{{ $devise->id }}
                                                </span>
                                                @if($devise->est_active)
                                                    <span class="badge devise-status-active">
                                                        <i class="fas fa-check-circle mr-1"></i>Active
                                                    </span>
                                                @else
                                                    <span class="badge devise-status-inactive">
                                                        <i class="fas fa-times-circle mr-1"></i>Inactive
                                                    </span>
                                                @endif
                                                @if($devise->est_devise_base)
                                                    <span class="badge devise-base">
                                                        <i class="fas fa-star mr-1"></i>Devise Principale
                                                    </span>
                                                @else
                                                    <span class="badge devise-secondary">
                                                        <i class="fas fa-star-half-alt mr-1"></i>Devise Secondaire
                                                    </span>
                                                @endif
                                                <span class="badge-custom">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    @if ($devise->created_at)
                                                        Créée le {{ $devise->created_at->format('d/m/Y') }}
                                                    @else
                                                        Date de création non disponible
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('admin.devise.edit', ['id' => $devise->id]) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit mr-1"></i>Modifier
                                                </a>
                                                <a href="{{ route('admin.system.dashboard') }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-tachometer-alt mr-1"></i>Tableau de Bord
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations principales de la devise -->
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-info-circle mr-2"></i>Informations Principales</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">ID Devise</div>
                                                    <div class="info-value">#{{ $devise->id }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Code Devise</div>
                                                    <div class="info-value">
                                                        <strong class="text-primary">{{ $devise->code_devise }}</strong>
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Nom Complet</div>
                                                    <div class="info-value">{{ $devise->nom_devise }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Symbole</div>
                                                    <div class="info-value">
                                                        <span class="font-weight-bold">{{ $devise->symbole }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Configuration et statut -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-cog mr-2"></i>Configuration</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Taux de Change</div>
                                                    <div class="info-value">
                                                        <span class="taux-change">{{ number_format($devise->taux_change, 4) }}</span>
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Type de Devise</div>
                                                    <div class="info-value">
                                                        @if($devise->est_devise_base)
                                                            <span class="badge devise-base">
                                                                <i class="fas fa-star mr-1"></i>Devise de Référence
                                                            </span>
                                                        @else
                                                            <span class="badge devise-secondary">
                                                                Devise Secondaire
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Statut -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-chart-line mr-2"></i>Statut</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Statut</div>
                                                    <div class="info-value">
                                                        @if($devise->est_active)
                                                            <span class="badge devise-status-active">
                                                                <i class="fas fa-check-circle mr-1"></i>Active
                                                            </span>
                                                        @else
                                                            <span class="badge devise-status-inactive">
                                                                <i class="fas fa-times-circle mr-1"></i>Inactive
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Utilisation</div>
                                                    <div class="info-value">
                                                        @if($devise->est_devise_base)
                                                            <span class="text-success">Devise principale du système</span>
                                                        @else
                                                            <span class="text-info">Devise secondaire</span>
                                                        @endif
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
                                                <h5><i class="fas fa-database mr-2"></i>Informations Système</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Date de création</div>
                                                    <div class="info-value">
                                                        @if ($devise->created_at)
                                                            {{ $devise->created_at->format('d/m/Y à H:i') }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Dernière modification</div>
                                                    <div class="info-value">
                                                        @if ($devise->updated_at)
                                                            {{ $devise->updated_at->format('d/m/Y à H:i') }}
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
                                                    <a href="{{ route('admin.devise.edit', ['id' => $devise->id]) }}"
                                                        class="btn btn-warning btn-profile">
                                                        <i class="fas fa-edit mr-2"></i>Modifier la Devise
                                                    </a>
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