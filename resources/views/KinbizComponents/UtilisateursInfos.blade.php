@extends('base')

@section('title')
Profil Utilisateur - {{ $utilisateur->nom }}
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

    .stars-rating {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        margin-left: 8px;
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

    .profile-photo {
        max-width: 150px;
        border-radius: 6px;
        border: 1px solid #e3e6f0;
    }

    /* Styles pour les nouvelles informations professionnelles */
    .info-badge {
        font-size: 0.75rem;
        padding: 4px 8px;
        margin: 2px;
        border-radius: 4px;
        display: inline-block;
    }

    .badge-department {
        background-color: #e3f2fd;
        color: #1976d2;
        border: 1px solid #bbdefb;
    }

    .badge-position {
        background-color: #e8f5e8;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }

    .badge-contract {
        background-color: #fff3e0;
        color: #ef6c00;
        border: 1px solid #ffe0b2;
    }

    .badge-status {
        background-color: #fce4ec;
        color: #c2185b;
        border: 1px solid #f8bbd9;
    }

    .badge-hire-date {
        background-color: #f3e5f5;
        color: #7b1fa2;
        border: 1px solid #e1bee7;
    }

    .phone-complete {
        font-family: monospace;
        font-size: 0.9rem;
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }

    .duree-entreprise {
        background: #fff3cd;
        color: #856404;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        border: 1px solid #ffeaa7;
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
                                                <i class="fas fa-user mr-2"></i>Profil Utilisateur
                                            </h5>
                                            <p class="text-muted mb-0">Détails du compte et informations personnelles</p>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="/">
                                                    <i class="fas fa-home"></i>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('admin.system.dashboard') }}">Gestion Utilisateurs</a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <span>Profil de {{ $utilisateur->nom }}</span>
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
                                        @if ($utilisateur->imageUrl)
                                            <img src="{{ Str::startsWith($utilisateur->imageUrl, 'http') ? $utilisateur->imageUrl : Storage::url($utilisateur->imageUrl) }}" 
                                                 class="profile-avatar" 
                                                 alt="{{ $utilisateur->nom }}">
                                        @else
                                            <div class="profile-avatar-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col">
                                        <h1 class="h3 mb-2">{{ $utilisateur->nom }}</h1>
                                        <p class="mb-1 text-muted">{{ $utilisateur->email }}</p>
                                        @if($utilisateur->nom_boutique)
                                            <p class="mb-3">
                                                <i class="fas fa-store mr-1 text-muted"></i>
                                                <strong>{{ $utilisateur->nom_boutique }}</strong>
                                            </p>
                                        @endif
                                        <div class="profile-badges">
                                            <span class="badge-custom">
                                                <i class="fas fa-id-badge mr-1"></i>ID #{{ $utilisateur->id }}
                                            </span>
                                            @if($utilisateur->statut)
                                                @php
                                                    $statusColors = [
                                                        'ACTIF' => 'success',
                                                        'INACTIF' => 'danger',
                                                        'CONGE' => 'warning'
                                                    ];
                                                    $statusIcons = [
                                                        'ACTIF' => 'check-circle',
                                                        'INACTIF' => 'times-circle',
                                                        'CONGE' => 'umbrella-beach'
                                                    ];
                                                @endphp
                                                <span class="badge badge-{{ $statusColors[$utilisateur->statut] ?? 'secondary' }}">
                                                    <i class="fas fa-{{ $statusIcons[$utilisateur->statut] ?? 'circle' }} mr-1"></i>
                                                    {{ $utilisateur->statut }}
                                                </span>
                                            @endif
                                            <span class="badge-custom">
                                                <i class="fas fa-calendar-alt mr-1"></i>Inscrit le {{ $utilisateur->created_at->format('d/m/Y') }}
                                            </span>
                                            @if($utilisateur->date_embauche)
                                                <span class="duree-entreprise">
                                                    <i class="fas fa-clock mr-1"></i>{{ $utilisateur->duree_entreprise }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit mr-1"></i>Modifier
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations personnelles -->
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="card-profile">
                                        <div class="card-header-profile">
                                            <h5><i class="fas fa-user mr-2"></i>Informations Personnelles</h5>
                                        </div>
                                        <div class="info-section">
                                            <div class="info-item">
                                                <div class="info-label">Nom complet</div>
                                                <div class="info-value">{{ $utilisateur->nom }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Adresse email</div>
                                                <div class="info-value">{{ $utilisateur->email }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Téléphone</div>
                                                <div class="info-value">
                                                    @if($utilisateur->telephone)
                                                        <span class="phone-complete">
                                                            {{ $utilisateur->indicatif ?? '+243' }} {{ $utilisateur->telephone }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non renseigné</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Adresse postale</div>
                                                <div class="info-value">
                                                    {{ $utilisateur->adresse ?? '<span class="text-muted">Non renseignée</span>' }}
                                                </div>
                                            </div>
                                         
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations professionnelles -->
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="card-profile">
                                        <div class="card-header-profile">
                                            <h5><i class="fas fa-briefcase mr-2"></i>Informations Professionnelles</h5>
                                        </div>
                                        <div class="info-section">
                                            <div class="info-item">
                                                <div class="info-label">Poste</div>
                                                <div class="info-value">
                                                    @if($utilisateur->poste)
                                                        <span class="info-badge badge-position">
                                                            <i class="fas fa-briefcase mr-1"></i>{{ $utilisateur->poste }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non défini</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Département</div>
                                                <div class="info-value">
                                                    @if($utilisateur->departement)
                                                        <span class="info-badge badge-department">
                                                            <i class="fas fa-building mr-1"></i>{{ $utilisateur->departement }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non défini</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Type de contrat</div>
                                                <div class="info-value">
                                                    @if($utilisateur->type_contrat)
                                                        <span class="info-badge badge-contract">
                                                            <i class="fas fa-file-contract mr-1"></i>{{ $utilisateur->type_contrat }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non défini</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Date d'embauche</div>
                                                <div class="info-value">
                                                    @if($utilisateur->date_embauche)
                                                        <span class="info-badge badge-hire-date">
                                                            <i class="fas fa-calendar-alt mr-1"></i>
                                                            {{ \Carbon\Carbon::parse($utilisateur->date_embauche)->format('d/m/Y') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non définie</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Statut professionnel</div>
                                                <div class="info-value">
                                                    @if($utilisateur->statut)
                                                        <span class="info-badge badge-status">
                                                            <i class="fas fa-{{ $statusIcons[$utilisateur->statut] ?? 'circle' }} mr-1"></i>
                                                            {{ $utilisateur->statut }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non défini</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Ancienneté</div>
                                                <div class="info-value">
                                                    @if($utilisateur->date_embauche)
                                                        <span class="duree-entreprise">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            {{ $utilisateur->duree_entreprise }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non calculable</span>
                                                    @endif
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
                                            <h5><i class="fas fa-cogs mr-2"></i>Informations Système</h5>
                                        </div>
                                        <div class="info-section">
                                            <div class="info-item">
                                                <div class="info-label">ID Utilisateur</div>
                                                <div class="info-value">#{{ $utilisateur->id }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Date de création</div>
                                                <div class="info-value">{{ $utilisateur->created_at->format('d/m/Y à H:i') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Dernière modification</div>
                                                <div class="info-value">{{ $utilisateur->updated_at->format('d/m/Y à H:i') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Statut du compte</div>
                                                <div class="info-value">
                                                    @if($utilisateur->statut)
                                                        <span class="badge badge-{{ $statusColors[$utilisateur->statut] ?? 'secondary' }}">
                                                            {{ $utilisateur->statut }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">Non défini</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Rôles attribués</div>
                                                <div class="info-value">
                                                    @forelse ($utilisateur->roles as $role)
                                                        <div class="d-inline-block mb-2">
                                                            <span class="role-badge">{{ $role->nom_role }}</span>
                                                            <div class="stars-rating small">
                                                                @php
                                                                    $niveauPermission = $role->niveau_permission ?? 1;
                                                                @endphp
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    <i class="fas fa-star {{ $i <= $niveauPermission ? 'text-warning' : 'text-muted' }}" style="font-size: 0.7rem;"></i>
                                                                @endfor
                                                                <small class="text-muted ml-1">(Niveau {{ $niveauPermission }})</small>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <span class="text-muted">Aucun rôle attribué</span>
                                                    @endforelse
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
                                                <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}" 
                                                   class="btn btn-warning btn-profile">
                                                    <i class="fas fa-edit mr-2"></i>Modifier le Profil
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