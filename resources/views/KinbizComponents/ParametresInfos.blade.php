@extends('base')

@section('title')
    Paramètres Système - #{{ $param_system->id }}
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

        .platform-logo {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #e3e6f0;
        }

        .platform-logo-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e3e6f0;
            color: #6c757d;
        }

        .color-preview {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: inline-block;
            margin-right: 10px;
            border: 1px solid #dee2e6;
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
                                                    <i class="fas fa-cogs mr-2"></i>Paramètres Système
                                                </h5>
                                                <p class="text-muted mb-0">Configuration globale de la plateforme</p>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}">Tableau de Bord</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span>Paramètres #{{ $param_system->id }}</span>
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
                                            @if($param_system->logo_plateforme)
                                                <img src="{{ asset('storage/' . $param_system->logo_plateforme) }}" 
                                                     class="profile-avatar" 
                                                     alt="{{ $param_system->nom_plateforme }}">
                                            @else
                                                <div class="profile-avatar-placeholder">
                                                    <i class="fas fa-cog"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col">
                                            <h1 class="h3 mb-2">{{ $param_system->nom_plateforme ?? 'Plateforme' }}</h1>
                                            <p class="mb-3 text-muted">{{ $param_system->slogan ?? 'Slogan non défini' }}</p>
                                            <div class="profile-badges">
                                                <span class="badge-custom">
                                                    <i class="fas fa-id-badge mr-1"></i>ID #{{ $param_system->id }}
                                                </span>
                                                <span class="badge {{ $param_system->maintenance_mode ? 'badge-warning' : 'badge-success' }}">
                                                    <i class="fas {{ $param_system->maintenance_mode ? 'fa-tools' : 'fa-check-circle' }} mr-1"></i>
                                                    {{ $param_system->maintenance_mode ? 'Maintenance' : 'Actif' }}
                                                </span>
                                                <span class="badge-custom">
                                                    <i class="fas fa-code-branch mr-1"></i>
                                                    Version {{ $param_system->version ?? '1.0.0' }}
                                                </span>
                                                <span class="badge-custom">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    @if ($param_system->created_at)
                                                        Créé le {{ $param_system->created_at->format('d/m/Y') }}
                                                    @else
                                                        Date non disponible
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="d-flex gap-2">
                                                @if (isset($param_system) && $param_system->id)
                                                    <a href="{{ route('admin.paramSystem.edit', ['id' => $param_system->id]) }}"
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

                                <!-- Informations de la plateforme -->
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-info-circle mr-2"></i>Informations de la Plateforme</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">ID Configuration</div>
                                                    <div class="info-value">#{{ $param_system->id }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Nom de la Plateforme</div>
                                                    <div class="info-value">{{ $param_system->nom_plateforme ?? 'Non défini' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Slogan</div>
                                                    <div class="info-value">{{ $param_system->slogan ?? 'Non défini' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Description</div>
                                                    <div class="info-value">{{ $param_system->description_plateforme ?? 'Non définie' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Version</div>
                                                    <div class="info-value">
                                                        <span class="badge badge-info">{{ $param_system->version ?? '1.0.0' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Configuration générale -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-globe mr-2"></i>Configuration Générale</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Devise par défaut</div>
                                                    <div class="info-value">
                                                        <span class="badge badge-secondary">{{ $param_system->devise_par_defaut ?? 'USD' }}</span>
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Fuseau horaire</div>
                                                    <div class="info-value">{{ $param_system->fuseau_horaire ?? 'UTC' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Format de date</div>
                                                    <div class="info-value">{{ $param_system->format_date ?? 'd/m/Y' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Langue par défaut</div>
                                                    <div class="info-value">
                                                        <span class="badge badge-light">{{ $param_system->langue_par_defaut ?? 'fr' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Paramètres d'apparence -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-palette mr-2"></i>Apparence</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Couleur principale</div>
                                                    <div class="info-value">
                                                        @if($param_system->couleur_principale)
                                                            <span class="color-preview" style="background-color: {{ $param_system->couleur_principale }}"></span>
                                                            {{ $param_system->couleur_principale }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Couleur secondaire</div>
                                                    <div class="info-value">
                                                        @if($param_system->couleur_secondaire)
                                                            <span class="color-preview" style="background-color: {{ $param_system->couleur_secondaire }}"></span>
                                                            {{ $param_system->couleur_secondaire }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Logo</div>
                                                    <div class="info-value">
                                                        @if($param_system->logo_plateforme)
                                                            <img src="{{ asset('storage/' . $param_system->logo_plateforme) }}" 
                                                                 class="platform-logo" 
                                                                 alt="Logo plateforme">
                                                        @else
                                                            <span class="text-muted">Aucun logo</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Favicon</div>
                                                    <div class="info-value">
                                                        @if($param_system->favicon_plateforme)
                                                            <img src="{{ asset('storage/' . $param_system->favicon_plateforme) }}" 
                                                                 class="platform-logo" 
                                                                 alt="Favicon">
                                                        @else
                                                            <span class="text-muted">Aucun favicon</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Paramètres de contact et sécurité -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-address-card mr-2"></i>Contact</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Email de contact</div>
                                                    <div class="info-value">{{ $param_system->email_contact ?? 'Non défini' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Téléphone</div>
                                                    <div class="info-value">{{ $param_system->telephone_contact ?? 'Non défini' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Adresse</div>
                                                    <div class="info-value">{{ $param_system->adresse_physique ?? 'Non définie' }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Site web</div>
                                                    <div class="info-value">
                                                        @if($param_system->site_web)
                                                            <a href="{{ $param_system->site_web }}" target="_blank">{{ $param_system->site_web }}</a>
                                                        @else
                                                            <span class="text-muted">Non défini</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Paramètres de sécurité et notifications -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-shield-alt mr-2"></i>Sécurité & Notifications</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="info-item">
                                                    <div class="info-label">Mode maintenance</div>
                                                    <div class="info-value">
                                                        @if($param_system->maintenance_mode)
                                                            <span class="badge badge-warning">Activé</span>
                                                        @else
                                                            <span class="badge badge-success">Désactivé</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Durée de session (min)</div>
                                                    <div class="info-value">{{ $param_system->duree_session ?? 120 }} minutes</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Tentatives de connexion</div>
                                                    <div class="info-value">{{ $param_system->tentatives_connexion ?? 3 }}</div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Taux TVA</div>
                                                    <div class="info-value">{{ $param_system->taux_tva ?? 0 }}%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Paramètres de stock et notifications -->
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card-profile">
                                            <div class="card-header-profile">
                                                <h5><i class="fas fa-bell mr-2"></i>Paramètres de Stock & Notifications</h5>
                                            </div>
                                            <div class="info-section">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="info-item">
                                                            <div class="info-label">Seuil d'alerte stock</div>
                                                            <div class="info-value">{{ $param_system->seuil_alerte_stock ?? 5 }} unités</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="info-item">
                                                            <div class="info-label">Marge bénéficiaire min</div>
                                                            <div class="info-value">{{ $param_system->marge_beneficiaire_min ?? 20 }}%</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="info-item">
                                                            <div class="info-label">Notifications stock faible</div>
                                                            <div class="info-value">
                                                                @if($param_system->notifier_stock_faible)
                                                                    <span class="badge badge-success">Activées</span>
                                                                @else
                                                                    <span class="badge badge-secondary">Désactivées</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="info-item">
                                                            <div class="info-label">Notifications stock épuisé</div>
                                                            <div class="info-value">
                                                                @if($param_system->notifier_stock_epuise)
                                                                    <span class="badge badge-success">Activées</span>
                                                                @else
                                                                    <span class="badge badge-secondary">Désactivées</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="info-item">
                                                            <div class="info-label">Notifications ventes</div>
                                                            <div class="info-value">
                                                                @if($param_system->notifier_ventes_journalieres)
                                                                    <span class="badge badge-success">Activées</span>
                                                                @else
                                                                    <span class="badge badge-secondary">Désactivées</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations système -->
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
                                                        @if ($param_system->created_at)
                                                            {{ $param_system->created_at->format('d/m/Y à H:i') }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="info-item">
                                                    <div class="info-label">Dernière modification</div>
                                                    <div class="info-value">
                                                        @if ($param_system->updated_at)
                                                            {{ $param_system->updated_at->format('d/m/Y à H:i') }}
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
                                                    <a href="{{ route('admin.paramSystem.edit', $param_system->id) }}"
                                                        class="btn btn-warning btn-profile">
                                                        <i class="fas fa-edit mr-2"></i>Modifier les Paramètres
                                                    </a>
                                                    <a href="{{ route('admin.system.dashboard') }}"
                                                        class="btn btn-primary btn-profile">
                                                        <i class="fas fa-tachometer-alt mr-2"></i>Tableau de Bord
                                                    </a>
                                                    <form action="{{ route('admin.paramSystem.delete', $param_system->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-danger btn-profile"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ces paramètres système ?')">
                                                            <i class="fas fa-trash mr-2"></i>Supprimer
                                                        </button>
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