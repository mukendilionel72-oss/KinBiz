@extends('base')

@section('title')
Profil Rôle - {{ $role->nom_role }}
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
                                                <i class="fas fa-user-tag mr-2"></i>Profil Rôle
                                            </h5>
                                            <p class="text-muted mb-0">Détails du rôle et informations système</p>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="/">
                                                    <i class="fas fa-home"></i>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('admin.system.dashboard') }}">Gestion des Rôles</a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <span>Profil de {{ $role->nom_role }}</span>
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
                                            <i class="fas fa-user-tag"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h1 class="h3 mb-2">{{ $role->nom_role }}</h1>
                                        <p class="mb-3 text-muted">{{ $role->description }}</p>
                                        <div class="profile-badges">
                                            <span class="badge-custom">
                                                <i class="fas fa-id-badge mr-1"></i>ID #{{ $role->id }}
                                            </span>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle mr-1"></i>Actif
                                            </span>
                                            <span class="badge-custom">
                                                <i class="fas fa-calendar-alt mr-1"></i>Créé le {{ $role->created_at->format('d/m/Y') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.roles.edit', $role->id) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit mr-1"></i>Modifier
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations du rôle - Pleine largeur -->
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="card-profile">
                                        <div class="card-header-profile">
                                            <h5><i class="fas fa-info-circle mr-2"></i>Informations du Rôle</h5>
                                        </div>
                                        <div class="info-section">
                                            <div class="info-item">
                                                <div class="info-label">ID</div>
                                                <div class="info-value">#{{ $role->id }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Nom du rôle</div>
                                                <div class="info-value">{{ $role->nom_role }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Description</div>
                                                <div class="info-value">{{ $role->description }}</div>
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
                                                <div class="info-value">{{ $role->created_at->format('d/m/Y à H:i') }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Dernière modification</div>
                                                <div class="info-value">{{ $role->updated_at->format('d/m/Y à H:i') }}</div>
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