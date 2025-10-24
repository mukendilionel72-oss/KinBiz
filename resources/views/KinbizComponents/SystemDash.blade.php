@extends('base')

@section('title')
    Administration du Système - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ===== STYLES POUR LES CARTES RÉDUITES ===== */
        .card {
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            background: #fff;
            margin-bottom: 12px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e3e6f0;
            padding: 10px 12px;
        }

        .card-header h5 {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
            font-size: 0.9rem;
        }

        .card-body {
            padding: 12px;
        }

        /* Statistiques compactes */
        .admin-stats {
            background: #fff;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 12px;
            height: 100%;
        }

        .stat-card {
            text-align: center;
            padding: 8px;
        }

        .stat-number {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 3px;
            color: #2c3e50;
        }

        .stat-label {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 3px;
        }

        .admin-stats small {
            font-size: 0.65rem;
            color: #8a93a2;
        }

        /* Filtres compacts */
        .filter-section {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 12px;
        }

        /* Images réduites */
        .platform-logo-small {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid #e3e6f0;
        }

        .platform-logo-placeholder {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e3e6f0;
            color: #6c757d;
            font-size: 0.8rem;
        }

        /* Avatars réduits */
        .rounded-circle {
            width: 26px;
            height: 26px;
        }

        /* État vide compact */
        .empty-state {
            padding: 1rem;
            text-align: center;
        }

        .empty-state i {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .empty-state h5 {
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 0.8rem;
            margin-bottom: 12px;
        }

        /* ===== STYLES EXISTANTS (conservés) ===== */
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 6px 6px;
            max-height: 150px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .search-suggestion-item {
            padding: 8px 10px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s ease;
            font-size: 0.85rem;
        }

        .search-suggestion-item:hover {
            background: #f8f9fa;
        }

        .search-suggestion-item:last-child {
            border-bottom: none;
        }

        .search-input-wrapper {
            position: relative;
        }

        .suggestion-icon {
            width: 18px;
            text-align: center;
            margin-right: 6px;
            font-size: 12px;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #6c757d;
            background: #f8f9fa;
            padding: 8px 10px;
        }

        .table td {
            padding: 8px 10px;
            font-size: 0.85rem;
        }

        .stars-rating {
            display: inline-flex;
            align-items: center;
            gap: 1px;
        }

        .stars-rating.small {
            font-size: 0.75rem;
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .search-input-group {
            position: relative;
        }

        .search-input-group .form-control {
            padding-right: 35px;
            font-size: 0.85rem;
        }

        .search-clear {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            z-index: 5;
            font-size: 0.8rem;
        }

        .search-clear:hover {
            color: #495057;
        }

        .auto-submit-info {
            font-size: 0.7rem;
            color: #6c757d;
            margin-top: 4px;
        }

        .current-search-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.7rem;
            margin-left: 6px;
        }

        /* Boutons compacts */
        .btn-table {
            padding: 3px 6px;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin: 1px;
            min-width: auto;
        }

        .btn-table i {
            font-size: 0.65rem;
        }

        /* Actions groupées dans les tableaux */
        .table-actions {
            display: flex;
            gap: 2px;
            flex-wrap: nowrap;
        }

        /* Badges compacts */
        .badge {
            font-size: 0.75rem;
            padding: 3px 6px;
        }

        .user-info-badge {
            font-size: 0.65rem;
            padding: 2px 4px;
            margin: 1px;
        }

        /* Styles pour les paramètres système */
        .param-status-active {
            background-color: #28a745;
            color: white;
        }

        .param-status-inactive {
            background-color: #6c757d;
            color: white;
        }

        .param-maintenance {
            background-color: #ffc107;
            color: #212529;
        }

        .user-department {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .user-position {
            background-color: #e8f5e8;
            color: #2e7d32;
        }

        .user-contract {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .user-status {
            background-color: #fce4ec;
            color: #c2185b;
        }

        .user-hire-date {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        .user-phone-complete {
            font-family: monospace;
            font-size: 0.8rem;
        }

        /* Styles pour les boutons de création et réinitialisation */
        .header-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-create {
            padding: 6px 12px;
            font-size: 0.8rem;
            min-width: auto;
        }

        .btn-reset {
            padding: 6px 12px;
            font-size: 0.8rem;
            min-width: auto;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-reset:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        /* Champs de recherche compacts */
        .search-input-compact {
            max-width: 300px;
        }

        .filter-row {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .filter-field {
            flex: 1;
            min-width: 250px;
        }

        .filter-actions {
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-body {
                padding: 10px;
            }

            .table-responsive {
                font-size: 0.8rem;
            }

            .btn-table {
                padding: 2px 4px;
                font-size: 0.65rem;
            }

            .filter-row {
                flex-direction: column;
            }

            .filter-field {
                min-width: 100%;
            }

            .header-actions {
                flex-wrap: wrap;
            }

            .search-input-compact {
                max-width: 100%;
            }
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
                            <div class="page-header pt-5">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="text-primary">
                                                    Console d'Administration Système
                                                </h5>
                                                <p class="text-muted mb-0">Interface de gestion centralisée des
                                                    utilisateurs, rôles, permissions, devises, catégories et paramètres</p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="#!" class="text-muted">Administration Système</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistiques globales -->
                            <div class="row mb-4">
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $utilisateurs->count() }}</div>
                                            <div class="stat-label">Utilisateurs Actifs</div>
                                            <small class="text-muted">Gestion des comptes utilisateurs</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $roles->count() }}</div>
                                            <div class="stat-label">Rôles Définis</div>
                                            <small class="text-muted">Profils de permissions système</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $assignations->count() }}</div>
                                            <div class="stat-label">Assignations Actives</div>
                                            <small class="text-muted">Liens utilisateurs-rôles</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $devises->count() }}</div>
                                            <div class="stat-label">Devises Configurées</div>
                                            <small class="text-muted">Gestion des devises système</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $categories->count() }}</div>
                                            <div class="stat-label">Catégories</div>
                                            <small class="text-muted">Gestion des catégories</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="admin-stats">
                                        <div class="stat-card">
                                            <div class="stat-number">{{ $parametres->count() }}</div>
                                            <div class="stat-label">Paramètres</div>
                                            <small class="text-muted">Configuration système</small>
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

                            <!-- Formulaire de filtres global -->
                            <form id="filterForm" method="GET" action="{{ route('admin.system.dashboard') }}">
                                <!-- Champs cachés pour le tri -->
                                <input type="hidden" name="user_sort" value="{{ request('user_sort') }}">
                                <input type="hidden" name="role_sort" value="{{ request('role_sort') }}">
                                <input type="hidden" name="assign_sort" value="{{ request('assign_sort') }}">
                                <input type="hidden" name="devise_sort" value="{{ request('devise_sort') }}">
                                <input type="hidden" name="categorie_sort" value="{{ request('categorie_sort') }}">
                                <input type="hidden" name="param_sort" value="{{ request('param_sort') }}">

                                <!-- Tableau des Catégories -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-tags mr-2"></i>Gestion des Catégories
                                                    <small class="text-muted ml-2" id="categoriesCount">
                                                        ({{ $categories->count() }} catégorie(s) enregistrée(s))
                                                        @if (request('categorie_search'))
                                                            <span class="current-search-badge">
                                                                Recherche: "{{ request('categorie_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.categorie.create') }}"
                                                        class="btn btn-success btn-create">
                                                        <i class="fas fa-plus-circle mr-1"></i>Nouvelle Catégorie
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Loading overlay -->
                                                <div class="loading-overlay" id="categoriesLoading"
                                                    style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres Catégories -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par nom ou
                                                                description</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="categorie_search" id="filterCategorieSearch"
                                                                        placeholder="Tapez le nom d'une catégorie ou une description..."
                                                                        value="{{ request('categorie_search') }}"
                                                                        data-suggestions-url="{{ route('admin.search.categories') }}"
                                                                        data-type="categorie_search" autocomplete="off">
                                                                    @if (request('categorie_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('categorie_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsCategorieSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                automatique - Les résultats se filtrent en temps réel
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="categoriesTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Utilisateur</th>
                                                                <th>Nom Catégorie</th>
                                                                <th>Description</th>
                                                                <th>Date de Création</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($categories as $categorie)
                                                                <tr>
                                                                    <td><span
                                                                            class="badge badge-light">#{{ $categorie->id }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            @if ($categorie->utilisateur && $categorie->utilisateur->imageUrl)
                                                                                <img src="{{ asset('storage/' . $categorie->utilisateur->imageUrl) }}"
                                                                                    class="rounded-circle mr-2"
                                                                                    width="32" height="32"
                                                                                    alt="{{ $categorie->utilisateur->nom }}">
                                                                            @else
                                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mr-2"
                                                                                    style="width: 32px; height: 32px;">
                                                                                    <i class="fas fa-user text-white"
                                                                                        style="font-size: 14px;"></i>
                                                                                </div>
                                                                            @endif
                                                                            <div>
                                                                                <strong>{{ $categorie->utilisateur->nom ?? 'Utilisateur inconnu' }}</strong>
                                                                                <br>
                                                                                <small
                                                                                    class="text-muted">{{ $categorie->utilisateur->email ?? 'Email non disponible' }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <strong>{{ $categorie->nom_categorie }}</strong>
                                                                    </td>
                                                                    <td>
                                                                        {{ Str::limit($categorie->description, 20) ?? 'Aucune description' }}
                                                                    </td>
                                                                    <td>{{ $categorie->created_at->format('d/m/Y H:i') }}
                                                                    </td>
                                                                    
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.categorie.show', ['id' => $categorie->id]) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter la catégorie">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.categorie.edit', ['id' => $categorie->id]) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier la catégorie">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.categorie.delete', $categorie->id) }}"
                                                                                method="POST" class="d-inline"
                                                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer la catégorie \u00AB {{ $categorie->nom_categorie }} \u00BB ? Cette action est irréversible.')">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer la catégorie">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="7" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-tags fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucune catégorie trouvée
                                                                            </h5>
                                                                            <p class="text-muted">Aucune catégorie ne
                                                                                correspond aux critères de recherche
                                                                                spécifiés</p>
                                                                            <a href="{{ route('admin.categorie.create') }}"
                                                                                class="btn btn-success mt-2">
                                                                                <i
                                                                                    class="fas fa-plus-circle mr-1"></i>Créer
                                                                                une nouvelle catégorie
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- Modal de confirmation de suppression (optionnel mais recommandé) -->
                                                <div class="modal fade" id="deleteCategoryModal" tabindex="-1"
                                                    aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="deleteCategoryModalLabel">
                                                                    Confirmation de suppression</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Êtes-vous sûr de vouloir supprimer la catégorie "<strong
                                                                        id="categoryNameToDelete"></strong>" ?</p>
                                                                <p class="text-danger mb-0"><small>Cette action est
                                                                        irréversible et supprimera définitivement la
                                                                        catégorie.</small></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Annuler</button>
                                                                <form id="deleteCategoryForm" method="POST"
                                                                    class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-danger">Supprimer
                                                                        définitivement</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Pagination -->
                                                @if ($categories->hasPages())
                                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                                        <div class="text-muted small">
                                                            Affichage de {{ $categories->firstItem() }} à
                                                            {{ $categories->lastItem() }} sur {{ $categories->total() }}
                                                            catégorie(s)
                                                        </div>
                                                        <div>
                                                            {{ $categories->links('pagination::bootstrap-5') }}
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau des Paramètres Système -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-cogs mr-2"></i>Paramètres Système
                                                    <small class="text-muted ml-2" id="paramsCount">
                                                        ({{ $parametres->count() }} configuration(s))
                                                        @if (request('param_search'))
                                                            <span class="current-search-badge">
                                                                Recherche: "{{ request('param_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.paramSystem.create') }}"
                                                        class="btn btn-primary btn-create">
                                                        <i class="fas fa-plus-circle mr-1"></i>Nouveau Paramètre
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Loading overlay -->
                                                <div class="loading-overlay" id="paramsLoading" style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres Paramètres - Version simplifiée -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par nom de
                                                                plateforme ou paramètre</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="param_search" id="filterParamSearch"
                                                                        placeholder="Tapez le nom de la plateforme ou un paramètre..."
                                                                        value="{{ request('param_search') }}"
                                                                        data-suggestions-url="{{ route('admin.system.search.universal') }}"
                                                                        data-type="param_search" autocomplete="off">
                                                                    @if (request('param_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('param_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsParamSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                automatique - Les résultats se filtrent en temps réel
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="paramsTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Plateforme</th>
                                                                <th>Logo</th>
                                                                <th>Version</th>
                                                                <th>Devise</th>
                                                                <th>Fuseau Horaire</th>
                                                                <th>Mode Maintenance</th>
                                                                <th>Statut</th>
                                                                <th>Date de Création</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($parametres as $parametre)
                                                                <tr>
                                                                    <td><span
                                                                            class="badge badge-light">#{{ $parametre->id }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <div>
                                                                            <strong>{{ $parametre->nom_plateforme ?? 'Non défini' }}</strong>
                                                                            @if ($parametre->slogan)
                                                                                <br>
                                                                                <small
                                                                                    class="text-muted">{{ Str::limit($parametre->slogan, 50) }}</small>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if ($parametre->logo_plateforme)
                                                                            <img src="{{ asset('storage/' . $parametre->logo_plateforme) }}"
                                                                                class="platform-logo-small"
                                                                                alt="{{ $parametre->nom_plateforme }}">
                                                                        @else
                                                                            <div class="platform-logo-placeholder">
                                                                                <i class="fas fa-cog"></i>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="badge badge-info">{{ $parametre->version ?? '1.0.0' }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="badge badge-secondary">{{ $parametre->devise_par_defaut ?? 'USD' }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <small
                                                                            class="text-muted">{{ $parametre->fuseau_horaire ?? 'UTC' }}</small>
                                                                    </td>
                                                                    <td>
                                                                        @if ($parametre->maintenance_mode)
                                                                            <span class="badge param-maintenance">
                                                                                <i class="fas fa-tools mr-1"></i>Activé
                                                                            </span>
                                                                        @else
                                                                            <span class="badge badge-success">
                                                                                <i class="fas fa-check mr-1"></i>Désactivé
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if ($parametre->maintenance_mode)
                                                                            <span class="badge param-status-inactive">
                                                                                <i
                                                                                    class="fas fa-pause-circle mr-1"></i>Maintenance
                                                                            </span>
                                                                        @else
                                                                            <span class="badge param-status-active">
                                                                                <i
                                                                                    class="fas fa-play-circle mr-1"></i>Actif
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $parametre->created_at->format('d/m/Y') }}</td>
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.paramSystem.show', $parametre->id) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter les paramètres">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.paramSystem.edit', $parametre->id) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier les paramètres">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.paramSystem.delete', $parametre->id) }}"
                                                                                method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer les paramètres"
                                                                                    onclick="return confirmDelete('paramètre système')">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="10" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-cogs fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucun paramètre système
                                                                                configuré</h5>
                                                                            <p class="text-muted">Aucune configuration
                                                                                système ne correspond aux critères de
                                                                                recherche spécifiés</p>
                                                                            <a href="{{ route('admin.paramSystem.create') }}"
                                                                                class="btn btn-primary mt-2">
                                                                                <i
                                                                                    class="fas fa-plus-circle mr-1"></i>Configurer
                                                                                les paramètres
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau des Utilisateurs -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-users-cog mr-2"></i>Gestion des Comptes Utilisateurs
                                                    <small class="text-muted ml-2" id="usersCount">
                                                        ({{ $utilisateurs->count() }} compte(s) trouvé(s))
                                                        @if (request('user_search'))
                                                            <span class="current-search-badge">
                                                                Recherche: "{{ request('user_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.utilisateur.form') }}"
                                                        class="btn btn-primary btn-create">
                                                        <i class="fas fa-user-plus mr-1"></i>Nouveau Compte
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Loading overlay -->
                                                <div class="loading-overlay" id="usersLoading" style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres Utilisateurs - Version simplifiée -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par nom
                                                                d'utilisateur</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="user_search" id="filterUserSearch"
                                                                        placeholder="Tapez le nom d'un utilisateur..."
                                                                        value="{{ request('user_search') }}"
                                                                        data-suggestions-url="{{ route('admin.search.users') }}"
                                                                        data-type="user_search" autocomplete="off">
                                                                    @if (request('user_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('user_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsUserSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                automatique - Les résultats se filtrent en temps réel
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="usersTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Utilisateur</th>
                                                                <th>Coordonnées</th>
                                                                <th>Téléphone</th>
                                                                <th>Informations Professionnelles</th>
                                                                <th>Profils & Permissions</th>
                                                                <th class="text-center">Statut</th>
                                                                <th class="text-center">Date</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($utilisateurs as $utilisateur)
                                                                <tr>
                                                                    <td><span
                                                                            class="badge badge-light">#{{ $utilisateur->id }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            @if ($utilisateur->imageUrl)
                                                                                <img src="{{ asset('storage/' . $utilisateur->imageUrl) }}"
                                                                                    class="rounded-circle mr-2"
                                                                                    width="32" height="32"
                                                                                    alt="{{ $utilisateur->nom }}">
                                                                            @else
                                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mr-2"
                                                                                    style="width: 32px; height: 32px;">
                                                                                    <i class="fas fa-user text-white"
                                                                                        style="font-size: 14px;"></i>
                                                                                </div>
                                                                            @endif
                                                                            <div>
                                                                                <strong>{{ $utilisateur->nom }}</strong>
                                                                                @if ($utilisateur->nom_boutique)
                                                                                    <br>
                                                                                    <small
                                                                                        class="text-muted">{{ $utilisateur->nom_boutique }}</small>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>{{ $utilisateur->email }}</td>
                                                                    <td>
                                                                        @if ($utilisateur->telephone)
                                                                            <span class="user-phone-complete">
                                                                                {{ $utilisateur->indicatif ?? '+243' }}
                                                                                {{ $utilisateur->telephone }}
                                                                            </span>
                                                                        @else
                                                                            <span class="text-muted">Non renseigné</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <div class="d-flex flex-wrap gap-1 mb-1">
                                                                            @if ($utilisateur->poste)
                                                                                <span
                                                                                    class="badge user-position user-info-badge"
                                                                                    title="Poste">
                                                                                    <i
                                                                                        class="fas fa-briefcase mr-1"></i>{{ $utilisateur->poste }}
                                                                                </span>
                                                                            @endif
                                                                            @if ($utilisateur->departement)
                                                                                <span
                                                                                    class="badge user-department user-info-badge"
                                                                                    title="Département">
                                                                                    <i
                                                                                        class="fas fa-building mr-1"></i>{{ $utilisateur->departement }}
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                        <div class="d-flex flex-wrap gap-1">
                                                                            @if ($utilisateur->type_contrat)
                                                                                <span
                                                                                    class="badge user-contract user-info-badge"
                                                                                    title="Type de contrat">
                                                                                    <i
                                                                                        class="fas fa-file-contract mr-1"></i>{{ $utilisateur->type_contrat }}
                                                                                </span>
                                                                            @endif
                                                                            @if ($utilisateur->date_embauche)
                                                                                <span
                                                                                    class="badge user-hire-date user-info-badge"
                                                                                    title="Date d'embauche">
                                                                                    <i
                                                                                        class="fas fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($utilisateur->date_embauche)->format('d/m/Y') }}
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @foreach ($utilisateur->roles as $role)
                                                                            <div class="mb-1">
                                                                                <span
                                                                                    class="badge badge-primary mb-1">{{ $role->nom_role }}</span>
                                                                                <div class="stars-rating small">
                                                                                    @php
                                                                                        $niveauPermission =
                                                                                            $role->niveau_permission ??
                                                                                            1;
                                                                                    @endphp
                                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                                        <i
                                                                                            class="fas fa-star {{ $i <= $niveauPermission ? 'text-warning' : 'text-muted' }}"></i>
                                                                                    @endfor
                                                                                    <small class="text-muted ml-1">(Niveau
                                                                                        {{ $niveauPermission }})</small>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        @if ($utilisateur->statut)
                                                                            @php
                                                                                $statusColors = [
                                                                                    'ACTIF' => 'success',
                                                                                    'INACTIF' => 'danger',
                                                                                    'CONGE' => 'warning',
                                                                                ];
                                                                                $statusIcons = [
                                                                                    'ACTIF' => 'check-circle',
                                                                                    'INACTIF' => 'times-circle',
                                                                                    'CONGE' => 'umbrella-beach',
                                                                                ];
                                                                            @endphp
                                                                            <span
                                                                                class="badge badge-{{ $statusColors[$utilisateur->statut] ?? 'secondary' }}">
                                                                                <i
                                                                                    class="fas fa-{{ $statusIcons[$utilisateur->statut] ?? 'circle' }} mr-1"></i>
                                                                                {{ $utilisateur->statut }}
                                                                            </span>
                                                                        @else
                                                                            <span class="badge badge-secondary">Non
                                                                                défini</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $utilisateur->created_at->format('d/m/Y') }}
                                                                    </td>
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.utilisateur.show', $utilisateur->id) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter le profil">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier le compte">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.utilisateur.delete', $utilisateur->id) }}"
                                                                                method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer le compte"
                                                                                    onclick="return confirmDelete('utilisateur')">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="9" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-users fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucun compte utilisateur
                                                                                trouvé</h5>
                                                                            <p class="text-muted">Aucun utilisateur ne
                                                                                correspond aux critères de recherche
                                                                                spécifiés</p>
                                                                            <a href="{{ route('admin.utilisateur.form') }}"
                                                                                class="btn btn-primary mt-2">
                                                                                <i class="fas fa-user-plus mr-1"></i>Créer
                                                                                un nouveau compte
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau des Rôles -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-shield-alt mr-2"></i>Gestion des Profils de Rôles
                                                    <small class="text-muted ml-2" id="rolesCount">
                                                        ({{ $roles->count() }} profil(s) défini(s))
                                                        @if (request('role_search'))
                                                            <span class="current-search-badge">
                                                                Recherche: "{{ request('role_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.roles.formulaire') }}"
                                                        class="btn btn-success btn-create">
                                                        <i class="fas fa-plus mr-1"></i>Nouveau Profil
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Loading overlay -->
                                                <div class="loading-overlay" id="rolesLoading" style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres Rôles - Version simplifiée -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par nom de
                                                                rôle</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="role_search" id="filterRoleSearch"
                                                                        placeholder="Tapez le nom d'un rôle..."
                                                                        value="{{ request('role_search') }}"
                                                                        data-suggestions-url="{{ route('admin.search.roles') }}"
                                                                        data-type="role_search" autocomplete="off">
                                                                    @if (request('role_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('role_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsRoleSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                automatique - Les résultats se filtrent en temps réel
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="rolesTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Profil de Rôle</th>
                                                                <th>Description</th>
                                                                <th>Niveau d'Accès</th>
                                                                <th>Utilisateurs Associés</th>
                                                                <th>Date de Création</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($roles as $role)
                                                                @php
                                                                    $niveauPermission = $role->niveau_permission ?? 1;
                                                                    $couleurNiveau = match ($niveauPermission) {
                                                                        1 => 'danger',
                                                                        2 => 'warning',
                                                                        3 => 'info',
                                                                        4 => 'primary',
                                                                        5 => 'success',
                                                                        default => 'secondary',
                                                                    };
                                                                @endphp
                                                                <tr>
                                                                    <td><span
                                                                            class="badge badge-light">#{{ $role->id }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <strong>{{ $role->nom_role }}</strong>
                                                                    </td>
                                                                    <td>{{ $role->description ?? 'Description non définie' }}
                                                                    </td>
                                                                    <td>
                                                                        <div class="stars-rating">
                                                                            @for ($i = 1; $i <= 5; $i++)
                                                                                <i
                                                                                    class="fas fa-star {{ $i <= $niveauPermission ? 'text-warning' : 'text-muted' }}"></i>
                                                                            @endfor
                                                                            <span
                                                                                class="badge badge-{{ $couleurNiveau }} ml-2">
                                                                                Niveau {{ $niveauPermission }}
                                                                            </span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="badge badge-info">{{ $role->utilisateurs_count }}
                                                                            compte(s)</span>
                                                                    </td>
                                                                    <td>{{ $role->created_at->format('d/m/Y') }}</td>
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.roles.show', $role->id) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter le profil">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier le rôle">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.roles.delete', $role->id) }}"
                                                                                method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer le rôle"
                                                                                    onclick="return confirmDelete('rôle')">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="7" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucun profil de rôle
                                                                                trouvé</h5>
                                                                            <p class="text-muted">Aucun rôle ne correspond
                                                                                aux critères de recherche spécifiés</p>
                                                                            <a href="{{ route('admin.role.create') }}"
                                                                                class="btn btn-success mt-2">
                                                                                <i class="fas fa-plus mr-1"></i>Créer un
                                                                                nouveau profil
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau des Assignations -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-user-check mr-2"></i>Gestion des Assignations de Rôles
                                                    <small class="text-muted ml-2" id="assignationsCount">
                                                        ({{ $assignations->count() }} assignation(s) active(s))
                                                        @if (request('assign_search'))
                                                            <span class="current-search-badge">
                                                                Recherche: "{{ request('assign_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.utilisateurRole.create') }}"
                                                        class="btn btn-info btn-create">
                                                        <i class="fas fa-link mr-1"></i>Nouvelle Assignation
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Loading overlay -->
                                                <div class="loading-overlay" id="assignationsLoading"
                                                    style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres Assignations - Version simplifiée -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par
                                                                utilisateur ou rôle</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="assign_search" id="filterAssignSearch"
                                                                        placeholder="Tapez le nom d'un utilisateur ou rôle..."
                                                                        value="{{ request('assign_search') }}"
                                                                        data-suggestions-url="{{ route('admin.search.assignations') }}"
                                                                        data-type="assign_search" autocomplete="off">
                                                                    @if (request('assign_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('assign_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsAssignSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                automatique - Les résultats se filtrent en temps réel
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="assignationsTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Utilisateur</th>
                                                                <th>Profil Attribué</th>
                                                                <th>Date d'Assignation</th>
                                                                <th>Assigné par</th>
                                                                <th>Statut</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($assignations as $assignation)
                                                                @php
                                                                    $niveauPermission =
                                                                        $assignation->role->niveau_permission ?? 1;
                                                                @endphp
                                                                <tr>
                                                                    <td><span
                                                                            class="badge badge-light">#{{ $assignation->id }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            @if ($assignation->utilisateur->imageUrl)
                                                                                <img src="{{ asset('storage/' . $assignation->utilisateur->imageUrl) }}"
                                                                                    class="rounded-circle mr-2"
                                                                                    width="32" height="32"
                                                                                    alt="{{ $assignation->utilisateur->nom }}">
                                                                            @else
                                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mr-2"
                                                                                    style="width: 32px; height: 32px;">
                                                                                    <i class="fas fa-user text-white"
                                                                                        style="font-size: 14px;"></i>
                                                                                </div>
                                                                            @endif
                                                                            <div>
                                                                                <strong>{{ $assignation->utilisateur->nom }}</strong>
                                                                                <br>
                                                                                <small
                                                                                    class="text-muted">{{ $assignation->utilisateur->email }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div>
                                                                            <span
                                                                                class="badge badge-primary mb-1">{{ $assignation->role->nom_role }}</span>
                                                                            <div class="stars-rating small">
                                                                                @for ($i = 1; $i <= 5; $i++)
                                                                                    <i
                                                                                        class="fas fa-star {{ $i <= $niveauPermission ? 'text-warning' : 'text-muted' }}"></i>
                                                                                @endfor
                                                                                <small class="text-muted ml-1">(Niveau
                                                                                    {{ $niveauPermission }})</small>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>{{ $assignation->created_at->format('d/m/Y H:i') }}
                                                                    </td>
                                                                    <td>Système</td>
                                                                    <td>
                                                                        <span class="badge badge-success">Assignation
                                                                            Active</span>
                                                                    </td>
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.utilisateurRole.show', $assignation->id) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter l'assignation">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.utilisateurRole.edit', $assignation->id) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier l'assignation">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.utilisateurRole.delete', $assignation->id) }}"
                                                                                method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer l'assignation"
                                                                                    onclick="return confirmDelete('assignation')">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="7" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-user-check fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucune assignation
                                                                                trouvée</h5>
                                                                            <p class="text-muted">Aucune assignation ne
                                                                                correspond aux critères de recherche
                                                                                spécifiés</p>
                                                                            <a href="{{ route('admin.utilisateurRole.create') }}"
                                                                                class="btn btn-info mt-2">
                                                                                <i class="fas fa-link mr-1"></i>Créer une
                                                                                nouvelle assignation
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau des Devises -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card position-relative">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-money-bill-wave mr-2"></i>Gestion des Devises
                                                    <small class="text-muted ml-2" id="devisesCount">
                                                        ({{ $devises->total() }} devise(s) enregistrée(s))
                                                        @if (request('devise_search'))
                                                            <span class="current-search-badge">
                                                                Filtre : "{{ request('devise_search') }}"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </h5>
                                                <div class="header-actions">
                                                    <a href="{{ route('admin.devise.create') }}"
                                                        class="btn btn-success btn-create">
                                                        <i class="fas fa-plus mr-1"></i>Nouvelle Devise
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-reset"
                                                        onclick="window.location.href='{{ route('admin.system.dashboard') }}'"
                                                        title="Réinitialiser la page">
                                                        <i class="fas fa-redo-alt mr-1"></i>Réinitialiser
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body position-relative">
                                                <!-- Indicateur de chargement -->
                                                <div class="loading-overlay" id="devisesLoading" style="display: none;">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Chargement en cours...</span>
                                                    </div>
                                                </div>

                                                <!-- Filtres de recherche -->
                                                <div class="filter-section">
                                                    <div class="filter-row">
                                                        <div class="filter-field">
                                                            <label class="form-label small text-muted">Recherche par code
                                                                ou libellé</label>
                                                            <div class="search-input-wrapper">
                                                                <div class="search-input-group">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm search-input search-input-compact"
                                                                        name="devise_search" id="filterDeviseSearch"
                                                                        placeholder="Saisissez un code devise (USD, EUR...) ou un libellé..."
                                                                        value="{{ request('devise_search') }}"
                                                                        data-suggestions-url="{{ route('admin.search.devises') }}"
                                                                        data-type="devise_search" autocomplete="off">
                                                                    @if (request('devise_search'))
                                                                        <button type="button" class="search-clear"
                                                                            onclick="clearSearch('devise_search')">
                                                                            <i class="fas fa-times"></i>
                                                                        </button>
                                                                    @endif
                                                                </div>
                                                                <div class="search-suggestions"
                                                                    id="suggestionsDeviseSearch"></div>
                                                            </div>
                                                            <div class="auto-submit-info">
                                                                <i class="fas fa-info-circle mr-1"></i>Recherche
                                                                instantanée - Les résultats se mettent à jour
                                                                automatiquement
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Tableau des données -->
                                                <div class="table-responsive">
                                                    <table class="table table-hover" id="devisesTable">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th scope="col">Réf.</th>
                                                                <th scope="col">Code Devise</th>
                                                                <th scope="col">Libellé</th>
                                                                <th scope="col">Symbole</th>
                                                                <th scope="col">Taux de Change</th>
                                                                <th scope="col">Devise de Référence</th>
                                                                <th scope="col">Statut</th>
                                                                <th scope="col">Date de Création</th>
                                                                <th scope="col">Dernière Mise à Jour</th>
                                                                <th scope="col" class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($devises as $devise)
                                                                <tr>
                                                                    <td class="text-muted">{{ $loop->iteration }}</td>

                                                                    <td>
                                                                        <strong
                                                                            class="text-primary">{{ $devise->code_devise }}</strong>
                                                                    </td>
                                                                    <td>{{ $devise->nom_devise }}</td>
                                                                    <td>
                                                                        <span
                                                                            class="font-weight-bold">{{ $devise->symbole }}</span>
                                                                    </td>
                                                                    <td>
                                                                        <span
                                                                            class="badge badge-light font-monospace">{{ number_format($devise->taux_change, 4) }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if ($devise->est_devise_base)
                                                                            <span class="badge badge-primary">
                                                                                <i class="fas fa-star mr-1"></i>Devise
                                                                                Principale
                                                                            </span>
                                                                        @else
                                                                            <span class="badge badge-secondary">Devise
                                                                                Secondaire</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if ($devise->est_active)
                                                                            <span class="badge badge-success">
                                                                                <i
                                                                                    class="fas fa-check-circle mr-1"></i>Active
                                                                            </span>
                                                                        @else
                                                                            <span class="badge badge-danger">
                                                                                <i
                                                                                    class="fas fa-times-circle mr-1"></i>Inactive
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-muted small">
                                                                        {{ $devise->created_at->format('d/m/Y') }}</td>
                                                                    <td class="text-muted small">
                                                                        {{ $devise->updated_at->format('d/m/Y') }}</td>
                                                                    <td>
                                                                        <div class="table-actions">
                                                                            <a href="{{ route('admin.devise.show', ['id' => $devise->id]) }}"
                                                                                class="btn btn-info btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Consulter les détails de la devise">
                                                                                <i class="fas fa-eye"></i>Voir
                                                                            </a>
                                                                            <a href="{{ route('admin.devise.edit', ['id' => $devise->id]) }}"
                                                                                class="btn btn-warning btn-table"
                                                                                data-toggle="tooltip"
                                                                                title="Modifier les paramètres de la devise">
                                                                                <i class="fas fa-edit"></i>Modif
                                                                            </a>
                                                                            <form
                                                                                action="{{ route('admin.devise.delete', $devise->id) }}"
                                                                                method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit"
                                                                                    class="btn btn-danger btn-table"
                                                                                    data-toggle="tooltip"
                                                                                    title="Supprimer définitivement la devise"
                                                                                    onclick="return confirmDelete('devise')">
                                                                                    <i class="fas fa-trash"></i>Supp
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="11" class="text-center py-4">
                                                                        <div class="empty-state">
                                                                            <i
                                                                                class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                                                            <h5 class="text-muted">Aucune devise
                                                                                enregistrée</h5>
                                                                            <p class="text-muted">Aucune devise ne
                                                                                correspond aux critères de recherche
                                                                                spécifiés</p>
                                                                            <a href="{{ route('admin.devise.create') }}"
                                                                                class="btn btn-success mt-2">
                                                                                <i class="fas fa-plus mr-1"></i>Ajouter la
                                                                                première devise
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- Pagination -->
                                                @if ($devises->hasPages())
                                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                                        <div class="text-muted small">
                                                            Affichage de {{ $devises->firstItem() }} à
                                                            {{ $devises->lastItem() }} sur {{ $devises->total() }}
                                                            devise(s)
                                                        </div>
                                                        <div>
                                                            {{ $devises->links('pagination::bootstrap-5') }}
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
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

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="confirmModalLabel">Confirmation de suppression</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary confirmDeleteAction">Supprimer</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // FONCTION RÉINITIALISER
        function resetPage() {
            window.location = "{{ route('admin.system.dashboard') }}";
        }

        $(document).ready(function() {
            // Initialisation des tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Recherche en temps réel avec suggestions SANS soumission automatique
            $('.search-input').on('input', function() {
                const input = $(this);
                const searchTerm = input.val().trim();
                const suggestionsId = '#suggestions' + input.attr('id').replace('filter', '');
                const suggestionsElement = $(suggestionsId);

                // Masquer les suggestions si le champ est vide
                if (searchTerm.length === 0) {
                    suggestionsElement.hide();
                    return;
                }

                // Afficher les suggestions après 1 caractère
                if (searchTerm.length >= 1) {
                    fetchSuggestions(input, searchTerm, suggestionsElement);
                }
            });

            // Validation avec la touche Entrée
            $('.search-input').on('keypress', function(e) {
                if (e.which === 13) { // Touche Entrée
                    e.preventDefault();
                    validateSearch(this);
                }
            });

            // Cacher les suggestions quand on clique ailleurs
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.search-input-wrapper').length) {
                    $('.search-suggestions').hide();
                }
            });

            // Focus sur les champs de recherche pour réafficher les suggestions
            $('.search-input').on('focus', function() {
                const searchTerm = $(this).val().trim();
                if (searchTerm.length >= 1) {
                    const suggestionsId = '#suggestions' + $(this).attr('id').replace('filter', '');
                    const suggestionsElement = $(suggestionsId);
                    if (suggestionsElement.children().length > 0) {
                        suggestionsElement.show();
                    }
                }
            });

            // Initialisation du sélecteur de colonnes pour les catégories
            initializeCategoriesColumnSelector();

            // Initialisation du sélecteur de colonnes pour les devises
            initializeColumnSelector();

            // Gestion de la suppression des devises
            initializeDeleteButtons();
        });

        // ===== FONCTIONS POUR LA SUPPRESSION DES CATÉGORIES =====

        // Fonction de confirmation de suppression pour les catégories
        function confirmCategoryDelete(categoryId, categoryName) {
            if (confirm(
                    `Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ? Cette action est irréversible.`)) {
                // Soumettre le formulaire correspondant
                document.getElementById(`deleteCategoryForm-${categoryId}`).submit();
                return true;
            }
            return false;
        }

        // Fonction pour afficher le modal de suppression (optionnel)
        function showCategoryDeleteModal(categoryId, categoryName) {
            // Mettre à jour le nom de la catégorie dans le modal
            document.getElementById('categoryNameToDelete').textContent = categoryName;

            // Mettre à jour l'action du formulaire dans le modal
            const form = document.getElementById('deleteCategoryForm');
            form.action = "{{ route('admin.categorie.delete', ':id') }}".replace(':id', categoryId);

            // Afficher le modal
            $('#deleteCategoryModal').modal('show');
        }

        // ===== FONCTIONS EXISTANTES =====

        // Fonction pour initialiser le sélecteur de colonnes pour les catégories
        function initializeCategoriesColumnSelector() {
            const tableHeaders = document.querySelectorAll('#categoriesTable th');
            const columnSelector = document.getElementById('columnSelectorCategories');

            // Vérifier si l'élément existe
            if (!columnSelector) return;

            tableHeaders.forEach(function(header, index) {
                const li = document.createElement('li');
                const a = document.createElement('a');
                const div = document.createElement('div');
                a.className = 'dropdown-item';
                div.className = 'form-check form-switch';
                const label = document.createElement('label');
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.role = "switch";
                checkbox.className = 'columnSelectorCategories form-check-input';
                checkbox.dataset.column = index;
                checkbox.checked = true; // Sélectionner par défaut

                checkbox.addEventListener('change', function() {
                    const columnIndex = parseInt(checkbox.dataset.column);
                    toggleCategoriesColumn(columnIndex, checkbox.checked);
                    saveCategoriesSelection();
                });

                label.appendChild(document.createTextNode(header.textContent));
                div.appendChild(label);
                div.appendChild(checkbox);
                a.appendChild(div);
                li.appendChild(a);
                columnSelector.appendChild(li);
            });

            // Chargement des valeurs sauvegardées
            loadCategoriesSavedSelection();
        }

        // Fonction pour masquer/afficher les colonnes des catégories
        function toggleCategoriesColumn(columnIndex, show) {
            const dataTable = document.getElementById('categoriesTable');
            if (!dataTable) return;

            const cells = dataTable.querySelectorAll(
                `tr td:nth-child(${columnIndex + 1}), th:nth-child(${columnIndex + 1})`);

            cells.forEach(function(cell) {
                if (show) {
                    cell.style.display = ''; // Affiche la colonne
                } else {
                    cell.style.display = 'none'; // Masque la colonne
                }
            });
        }

        // Sauvegarde de la sélection des colonnes pour les catégories
        function saveCategoriesSelection() {
            const selectedColumns = Array.from(document.querySelectorAll('.columnSelectorCategories'))
                .filter(c => c.checked)
                .map(c => c.dataset.column);
            localStorage.setItem('selectedColumns#Categories', JSON.stringify(selectedColumns));
        }

        // Chargement de la sélection des colonnes pour les catégories
        function loadCategoriesSavedSelection() {
            const savedSelection = localStorage.getItem('selectedColumns#Categories');
            if (savedSelection) {
                const selectedColumns = JSON.parse(savedSelection);
                selectedColumns.forEach(function(columnIndex) {
                    const checkbox = document.querySelector(
                        `.columnSelectorCategories[data-column="${columnIndex}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                        toggleCategoriesColumn(parseInt(columnIndex), true);
                    }
                });
            }
        }

        // Fonction pour initialiser le sélecteur de colonnes pour les devises
        function initializeColumnSelector() {
            const tableHeaders = document.querySelectorAll('#devisesTable th');
            const columnSelector = document.getElementById('columnSelector');

            if (!columnSelector) return;

            tableHeaders.forEach(function(header, index) {
                const li = document.createElement('li');
                const a = document.createElement('a');
                const div = document.createElement('div');
                a.className = 'dropdown-item';
                div.className = 'form-check form-switch';
                const label = document.createElement('label');
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.role = "switch";
                checkbox.className = 'columnSelector form-check-input';
                checkbox.dataset.column = index;
                checkbox.checked = true; // Sélectionner par défaut

                checkbox.addEventListener('change', function() {
                    const columnIndex = parseInt(checkbox.dataset.column);
                    toggleColumn(columnIndex, checkbox.checked);
                    saveSelection();
                });

                label.appendChild(document.createTextNode(header.textContent));
                div.appendChild(label);
                div.appendChild(checkbox);
                a.appendChild(div);
                li.appendChild(a);
                columnSelector.appendChild(li);
            });

            // Chargement des valeurs sauvegardées
            loadSavedSelection();
        }

        // Fonction pour masquer/afficher les colonnes
        function toggleColumn(columnIndex, show) {
            const dataTable = document.getElementById('devisesTable');
            if (!dataTable) return;

            const cells = dataTable.querySelectorAll(
                `tr td:nth-child(${columnIndex + 1}), th:nth-child(${columnIndex + 1})`);

            cells.forEach(function(cell) {
                if (show) {
                    cell.style.display = ''; // Affiche la colonne
                } else {
                    cell.style.display = 'none'; // Masque la colonne
                }
            });
        }

        // Sauvegarde de la sélection des colonnes
        function saveSelection() {
            const selectedColumns = Array.from(document.querySelectorAll('.columnSelector'))
                .filter(c => c.checked)
                .map(c => c.dataset.column);
            localStorage.setItem('selectedColumns#Devise', JSON.stringify(selectedColumns));
        }

        // Chargement de la sélection des colonnes
        function loadSavedSelection() {
            const savedSelection = localStorage.getItem('selectedColumns#Devise');
            if (savedSelection) {
                const selectedColumns = JSON.parse(savedSelection);
                selectedColumns.forEach(function(columnIndex) {
                    const checkbox = document.querySelector(`.columnSelector[data-column="${columnIndex}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                        toggleColumn(parseInt(columnIndex), true);
                    }
                });
            }
        }

        // Fonction pour initialiser les boutons de suppression
        function initializeDeleteButtons() {
            const deleteButtons = document.querySelectorAll('.deleteBtn');
            deleteButtons.forEach(deleteButton => {
                deleteButton.addEventListener('click', (event) => {
                    event.preventDefault();
                    const {
                        id
                    } = deleteButton.dataset;
                    const modalBody = document.querySelector('.modal-body');
                    modalBody.innerHTML =
                        `Êtes-vous sûr de vouloir supprimer cette devise ? Cette action est irréversible.`;

                    const modal = new bootstrap.Modal(document.querySelector('#confirmModal'));
                    modal.show();

                    const confirmDeleteBtn = document.querySelector('.confirmDeleteAction');

                    // Supprimer les anciens événements pour éviter les duplications
                    const newConfirmDeleteBtn = confirmDeleteBtn.cloneNode(true);
                    confirmDeleteBtn.parentNode.replaceChild(newConfirmDeleteBtn, confirmDeleteBtn);

                    newConfirmDeleteBtn.addEventListener('click', async () => {
                        const csrfToken = document.head.querySelector('meta[name="csrf-token"]')
                            .content;
                        const response = await fetch('/admin/devises/delete/' + id, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        const result = await response.json();

                        if (result && result.isSuccess) {
                            window.location.href = window.location.href;
                        }

                        modal.hide();
                    });
                });
            });
        }

        // Fonction pour valider la recherche manuellement
        function validateSearch(element) {
            showLoadingForSection(element);
            $('#filterForm').submit();
        }

        // Fonction pour les suggestions
        function fetchSuggestions(input, searchTerm, suggestionsElement) {
            const url = input.data('suggestions-url');
            const type = input.data('type');

            if (!url) {
                console.error('URL de suggestions non définie');
                return;
            }

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    search: searchTerm,
                    type: type
                },
                success: function(response) {
                    if (response.results && response.results.length > 0) {
                        let suggestionsHtml = '';
                        response.results.forEach(function(item) {
                            const icon = getIconForType(item.type);
                            const typeLabel = getTypeLabel(item.type);

                            suggestionsHtml += `
                            <div class="search-suggestion-item" data-search-text="${item.search_text || item.id}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="suggestion-icon">${icon}</span>
                                        <div>
                                            <div class="font-weight-bold">${item.text}</div>
                                            <small class="text-muted">${typeLabel}</small>
                                        </div>
                                    </div>
                                    <small class="text-muted">Cliquer pour appliquer</small>
                                </div>
                            </div>`;
                        });
                        suggestionsElement.html(suggestionsHtml).show();

                        // Gérer le clic sur une suggestion
                        suggestionsElement.find('.search-suggestion-item').on('click', function() {
                            const searchText = $(this).data('search-text');
                            input.val(searchText);
                            suggestionsElement.hide();
                            // Validation automatique au clic sur une suggestion
                            validateSearch(input[0]);
                        });
                    } else {
                        suggestionsElement.html(
                            '<div class="search-suggestion-item text-muted text-center">Aucun résultat trouvé</div>'
                        ).show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la récupération des suggestions:', error);
                    suggestionsElement.hide();
                }
            });
        }

        // Helper functions pour les icônes et labels
        function getIconForType(type) {
            const icons = {
                'user_search': '👤',
                'role_search': '🛡️',
                'assign_search': '🔗',
                'devise_search': '💰',
                'param_search': '⚙️',
                'categorie_search': '🏷️'
            };
            return icons[type] || '🔍';
        }

        function getTypeLabel(type) {
            const labels = {
                'user_search': 'Utilisateur',
                'role_search': 'Rôle',
                'assign_search': 'Assignation',
                'devise_search': 'Devise',
                'param_search': 'Paramètre',
                'categorie_search': 'Catégorie'
            };
            return labels[type] || 'Résultat';
        }

        // Fonction pour déterminer quelle section afficher le loading
        function showLoadingForSection(element) {
            const id = $(element).attr('id');
            if (id.includes('user')) {
                showLoading('user');
            } else if (id.includes('role')) {
                showLoading('role');
            } else if (id.includes('assign')) {
                showLoading('assign');
            } else if (id.includes('devise')) {
                showLoading('devise');
            } else if (id.includes('param')) {
                showLoading('param');
            } else if (id.includes('categorie')) {
                showLoading('categorie');
            }
        }

        // Fonction pour afficher le loading
        function showLoading(type) {
            const loadingElement = document.getElementById(type + 'sLoading');
            const tableElement = document.getElementById(type + 'sTable');

            if (loadingElement) loadingElement.style.display = 'flex';
            if (tableElement) tableElement.classList.add('loading');
        }

        // Fonction pour effacer un champ de recherche et valider
        function clearSearch(fieldName) {
            const inputElement = $('#filter' + fieldName.charAt(0).toUpperCase() + fieldName.slice(1));
            if (inputElement.length) {
                inputElement.val('');
                // Cacher les suggestions
                $('#suggestions' + inputElement.attr('id').replace('filter', '')).hide();
                // Valider pour vider les résultats
                validateSearch(inputElement[0]);
            }
        }

        // Fonction de confirmation de suppression (générique)
        function confirmDelete(type) {
            const messages = {
                'utilisateur': 'Êtes-vous sûr de vouloir supprimer définitivement cet utilisateur ? Cette action est irréversible.',
                'rôle': 'Êtes-vous sûr de vouloir supprimer ce profil de rôle ? Les utilisateurs associés perdront leurs permissions.',
                'assignation': 'Êtes-vous sûr de vouloir révoquer cette assignation ? L\'utilisateur perdra les permissions associées.',
                'devise': 'Êtes-vous sûr de vouloir supprimer cette devise ? Cette action est irréversible.',
                'catégorie': 'Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.',
                'paramètre système': 'Êtes-vous sûr de vouloir supprimer ces paramètres système ? Cette action est irréversible.'
            };

            return confirm(messages[type] || 'Êtes-vous sûr de vouloir supprimer cet élément ?');
        }

        // Fonction pour ajouter un bouton de validation manuelle (optionnel)
        function addManualSearchButtons() {
            $('.search-input-wrapper').each(function() {
                const wrapper = $(this);
                if (!wrapper.find('.search-validate-btn').length) {
                    wrapper.append(`
                    <button type="button" class="search-validate-btn btn btn-primary btn-sm" style="position: absolute; right: 35px; top: 50%; transform: translateY(-50%); z-index: 6; padding: 4px 8px;">
                        <i class="fas fa-search"></i>
                    </button>
                `);
                }
            });

            // Événement pour les boutons de validation
            $(document).on('click', '.search-validate-btn', function() {
                const input = $(this).closest('.search-input-wrapper').find('.search-input');
                validateSearch(input[0]);
            });
        }

        // Initialiser les boutons de validation au chargement
        $(document).ready(function() {
            addManualSearchButtons();
        });

        // Test de débogage des routes
        function testCategoryRoutes() {
            console.log('=== TEST DES ROUTES CATÉGORIES ===');
            console.log('Route show:', "{{ route('admin.categorie.show', 1) }}");
            console.log('Route edit:', "{{ route('admin.categorie.edit', 1) }}");
            console.log('Route delete:', "{{ route('admin.categorie.delete', 1) }}");
            console.log('==============================');
        }

        // Décommentez la ligne suivante pour tester les routes au chargement
        // $(document).ready(testCategoryRoutes);
    </script>
@endpush