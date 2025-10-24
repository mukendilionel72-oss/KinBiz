@extends('base')

@section('title')
    Tableau de Bord Analytics - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-bg: #ffffff;
            --border-color: #e3e6f0;
            --text-color: #2c3e50;
            --text-muted: #6c757d;
        }

        .pcoded-main-container {
            background: var(--light-bg);
            min-height: 100vh;
        }

        /* Cartes uniformisées avec le système */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: var(--card-bg);
            margin-bottom: 12px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 10px 12px;
            border-radius: 0 !important;
        }

        .card-header h5 {
            color: var(--text-color);
            font-weight: 600;
            margin: 0;
            font-size: 0.9rem;
        }

        .card-body {
            padding: 12px;
        }

        /* KPIs uniformisés */
        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 12px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 10px;
            background: var(--light-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .kpi-number {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 3px;
            color: var(--text-color);
            line-height: 1;
        }

        .kpi-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 3px;
            font-weight: 500;
        }

        .kpi-evolution {
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 5px;
        }

        .evolution-positive {
            color: var(--success-color);
        }

        .evolution-negative {
            color: var(--danger-color);
        }

        .kpi-description {
            font-size: 0.65rem;
            color: var(--text-muted);
            margin-top: 8px;
        }

        /* Graphiques */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .chart-controls {
            background: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 8px 12px;
        }

        .chart-period-btn {
            padding: 4px 8px;
            font-size: 0.7rem;
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            color: var(--text-muted);
            border-radius: 4px;
            margin-right: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .chart-period-btn:hover,
        .chart-period-btn.active {
            background: var(--accent-color);
            color: white;
            border-color: var(--accent-color);
        }

        /* Tableaux uniformisés */
        .table-modern {
            border-radius: 6px;
            overflow: hidden;
            width: 100%;
            background: var(--card-bg);
        }

        .table-modern thead th {
            background: var(--light-bg);
            border: none;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 8px 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .table-modern tbody td {
            padding: 8px 10px;
            border-color: var(--border-color);
            vertical-align: middle;
            font-size: 0.85rem;
            color: var(--text-color);
        }

        .table-modern tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        /* Badges uniformisés */
        .badge {
            font-size: 0.75rem;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 500;
        }

        .badge-primary { background-color: var(--accent-color); }
        .badge-success { background-color: var(--success-color); }
        .badge-warning { background-color: var(--warning-color); color: #212529; }
        .badge-danger { background-color: var(--danger-color); }
        .badge-info { background-color: #17a2b8; }
        .badge-secondary { background-color: var(--text-muted); }

        /* Section Multi-Devises */
        .multi-devise-card {
            background: var(--card-bg);
            color: var(--text-color);
            border-radius: 6px;
            padding: 0;
            overflow: hidden;
        }

        .multi-devise-card .card-header {
            background: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            color: var(--text-color);
        }

        .devise-item {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.3s ease;
        }

        .devise-item:hover {
            background: rgba(0, 0, 0, 0.02);
        }

        .devise-item:last-child {
            border-bottom: none;
        }

        .devise-symbole {
            font-size: 1rem;
            font-weight: 600;
            margin-right: 8px;
        }

        .devise-montant {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .devise-nombre {
            font-size: 0.7rem;
            opacity: 0.8;
        }

        /* Aperçu Taux CA */
        .taux-ca-section {
            background: var(--card-bg);
            border-radius: 6px;
            padding: 12px;
        }

        .taux-ca-item {
            text-align: center;
            padding: 10px;
            border-right: 1px solid var(--border-color);
        }

        .taux-ca-item:last-child {
            border-right: none;
        }

        .taux-ca-valeur {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--text-color);
            margin-bottom: 3px;
        }

        .taux-ca-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Alertes */
        .alert-item {
            border-left: 4px solid;
            border-radius: 4px;
            transition: all 0.3s ease;
            background: var(--card-bg);
            margin-bottom: 8px;
            padding: 10px;
            border: 1px solid var(--border-color);
        }

        .alert-item:hover {
            transform: translateX(3px);
        }

        .alert-stock-epuise {
            border-left-color: var(--danger-color);
        }

        .alert-stock-faible {
            border-left-color: var(--warning-color);
        }

        .alert-commandes {
            border-left-color: var(--accent-color);
        }

        .alert-credits {
            border-left-color: var(--warning-color);
        }

        .alert-inventaire {
            border-left-color: #9b59b6;
        }

        .alert-paiements {
            border-left-color: #e67e22;
        }

        .badge-purple {
            background-color: #9b59b6;
            color: white;
        }

        .badge-orange {
            background-color: #e67e22;
            color: white;
        }

        /* Produits */
        .product-img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        .product-img-placeholder {
            width: 32px;
            height: 32px;
            border-radius: 4px;
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Boutons uniformisés */
        .btn-sm {
            padding: 3px 6px;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .btn-outline-secondary {
            border-color: var(--border-color);
            color: var(--text-muted);
        }

        .btn-outline-secondary:hover {
            background-color: rgba(0, 0, 0, 0.05);
            color: var(--text-color);
        }

        /* En-tête de page */
        .page-header {
            background: var(--card-bg);
            border-radius: 6px;
            margin-bottom: 12px;
            padding: 15px;
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .page-header-title h5 {
            color: var(--text-color);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .page-header-title p {
            color: var(--text-muted);
            margin-bottom: 0;
            font-size: 0.8rem;
        }

        /* États vides */
        .empty-state {
            padding: 1rem;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 1.5rem;
            margin-bottom: 8px;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: var(--text-color);
        }

        .empty-state p {
            font-size: 0.8rem;
            margin-bottom: 12px;
        }

        /* Loading states */
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--accent-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-body {
                padding: 10px;
            }

            .kpi-card {
                padding: 10px;
            }

            .kpi-number {
                font-size: 1.1rem;
            }

            .taux-ca-item {
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                margin-bottom: 8px;
                padding: 8px;
            }

            .taux-ca-item:last-child {
                border-bottom: none;
                margin-bottom: 0;
            }

            .taux-ca-valeur {
                font-size: 1rem;
            }

            .chart-container {
                height: 250px;
            }
        }

        /* Couleurs pour les montants */
        .text-success {
            color: var(--success-color) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .text-warning {
            color: var(--warning-color) !important;
        }

        .text-danger {
            color: var(--danger-color) !important;
        }

        /* Scrollbar personnalisée */
        .pcoded-content ::-webkit-scrollbar {
            width: 6px;
        }

        .pcoded-content ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .pcoded-content ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .pcoded-content ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
@endsection

@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper pt-5">
                            <!-- En-tête -->
                            <div class="page-header pt-5">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="mb-2">
                                                    <i class="fas fa-chart-line mr-2"></i>Tableau de Bord Analytics
                                                </h5>
                                                <p class="mb-0">Vue d'ensemble de votre activité commerciale multi-devises</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Aperçu Taux de CA -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">
                                                <i class="fas fa-tachometer-alt mr-2"></i>Aperçu du Chiffre d'Affaires
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-xl-3 col-md-6">
                                                    <div class="taux-ca-item">
                                                        <div class="taux-ca-valeur" id="taux-ca-jour">
                                                            {{ number_format($apercuTauxCA['jour']->sum('ca_total') ?? 0, 0, ',', ' ') }}
                                                        </div>
                                                        <div class="taux-ca-label">Aujourd'hui</div>
                                                        <small class="text-muted" id="taux-ca-jour-devises">
                                                            {{ $apercuTauxCA['jour']->count() }} devise(s)
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6">
                                                    <div class="taux-ca-item">
                                                        <div class="taux-ca-valeur" id="taux-ca-semaine">
                                                            {{ number_format($apercuTauxCA['semaine']->sum('ca_total') ?? 0, 0, ',', ' ') }}
                                                        </div>
                                                        <div class="taux-ca-label">Cette Semaine</div>
                                                        <small class="text-muted" id="taux-ca-semaine-devises">
                                                            {{ $apercuTauxCA['semaine']->count() }} devise(s)
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6">
                                                    <div class="taux-ca-item">
                                                        <div class="taux-ca-valeur" id="taux-ca-mois">
                                                            {{ number_format($apercuTauxCA['mois']->sum('ca_total') ?? 0, 0, ',', ' ') }}
                                                        </div>
                                                        <div class="taux-ca-label">Ce Mois</div>
                                                        <small class="text-muted" id="taux-ca-mois-devises">
                                                            {{ $apercuTauxCA['mois']->count() }} devise(s)
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6">
                                                    <div class="taux-ca-item">
                                                        <div class="taux-ca-valeur" id="taux-ca-annee">
                                                            {{ number_format($apercuTauxCA['annee']->sum('ca_total') ?? 0, 0, ',', ' ') }}
                                                        </div>
                                                        <div class="taux-ca-label">Cette Année</div>
                                                        <small class="text-muted" id="taux-ca-annee-devises">
                                                            {{ $apercuTauxCA['annee']->count() }} devise(s)
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- KPIs Principaux sur une ligne -->
                            <div class="row mb-4">
                                <div class="col-xl-3 col-md-6">
                                    <div class="kpi-card">
                                        <div class="d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <div class="kpi-icon">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </div>
                                                <div class="kpi-number" id="kpi-ca">
                                                    {{ number_format($caJour ?? 0, 0, ',', ' ') }}
                                                    {{ $devisePrincipale ?? 'USD' }}
                                                </div>
                                                <div class="kpi-label">CA du Jour</div>
                                                <div class="kpi-evolution {{ ($evolutionCA ?? 0) >= 0 ? 'evolution-positive' : 'evolution-negative' }}"
                                                    id="kpi-evolution-ca">
                                                    <i class="fas fa-arrow-{{ ($evolutionCA ?? 0) >= 0 ? 'up' : 'down' }} mr-1"></i>
                                                    {{ abs($evolutionCA ?? 0) }}% vs hier
                                                </div>
                                            </div>
                                            <div class="kpi-description">
                                                Total converti en {{ $devisePrincipale ?? 'USD' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="kpi-card">
                                        <div class="d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <div class="kpi-icon">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </div>
                                                <div class="kpi-number" id="kpi-ventes">{{ $ventesJour ?? 0 }}</div>
                                                <div class="kpi-label">Transactions du Jour</div>
                                                <div class="kpi-evolution {{ ($evolutionVentes ?? 0) >= 0 ? 'evolution-positive' : 'evolution-negative' }}"
                                                    id="kpi-evolution-ventes">
                                                    <i class="fas fa-arrow-{{ ($evolutionVentes ?? 0) >= 0 ? 'up' : 'down' }} mr-1"></i>
                                                    {{ abs($evolutionVentes ?? 0) }}% vs hier
                                                </div>
                                            </div>
                                            <div class="kpi-description">
                                                Nombre total de transactions
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="kpi-card">
                                        <div class="d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <div class="kpi-icon">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="kpi-number" id="kpi-stock-faible">{{ $stockFaible ?? 0 }}</div>
                                                <div class="kpi-label">Stocks Faibles</div>
                                                <div class="kpi-evolution text-warning">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Surveillance requise
                                                </div>
                                            </div>
                                            <div class="kpi-description">
                                                Produits sous le seuil minimal
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <div class="kpi-card">
                                        <div class="d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <div class="kpi-icon">
                                                    <i class="fas fa-boxes"></i>
                                                </div>
                                                <div class="kpi-number" id="kpi-valeur-stock">
                                                    {{ number_format($valeurStock ?? 0, 0, ',', ' ') }}
                                                    {{ $devisePrincipale ?? 'USD' }}
                                                </div>
                                                <div class="kpi-label">Valeur du Stock</div>
                                            </div>
                                            <div class="kpi-description">
                                                Valeur totale de l'inventaire
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Graphiques Principaux -->
                            <div class="row mb-4">
                                <!-- Graphique Performance des Ventes -->
                                <div class="col-xl-8">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">
                                                <i class="fas fa-chart-line mr-2"></i>Performance des Ventes
                                            </h5>
                                            <div class="chart-controls">
                                                <button class="chart-period-btn active" data-period="30">30j</button>
                                                <button class="chart-period-btn" data-period="90">90j</button>
                                                <button class="chart-period-btn" data-period="180">6m</button>
                                                <button class="chart-period-btn" data-period="365">1an</button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="chart-container">
                                                <canvas id="performanceChart"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Graphique Ventes par Catégorie -->
                                <div class="col-xl-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">
                                                <i class="fas fa-chart-pie mr-2"></i>Ventes par Catégorie
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="chart-container">
                                                <canvas id="categoriesChart"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CA par Devise - Pleine largeur -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card multi-devise-card">
                                        <div class="card-header">
                                            <h5 class="mb-0">
                                                <i class="fas fa-globe mr-2"></i>CA par Devise - Aujourd'hui
                                            </h5>
                                        </div>
                                        <div class="card-body p-0">
                                            @forelse($tableauMultiDevises as $devise)
                                                <div class="devise-item">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="d-flex align-items-center">
                                                            <span class="devise-symbole">{{ $devise->symbole }}</span>
                                                            <div>
                                                                <div class="font-weight-bold">{{ $devise->code }}</div>
                                                                <small class="devise-nombre">{{ $devise->nombre_ventes }} ventes</small>
                                                            </div>
                                                        </div>
                                                        <div class="text-right">
                                                            <div class="devise-montant">
                                                                {{ number_format($devise->ca_total, 0, ',', ' ') }}
                                                                {{ $devise->code }}
                                                            </div>
                                                            <small class="devise-nombre">
                                                                Taux: {{ number_format($devise->taux_moyen, 4) }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="devise-item text-center py-4">
                                                    <i class="fas fa-money-bill-wave fa-2x mb-2 opacity-50"></i>
                                                    <p class="mb-0">Aucune vente aujourd'hui</p>
                                                </div>
                                            @endforelse

                                            @if ($tableauMultiDevises->count() > 0)
                                                <div class="devise-item" style="background: rgba(0, 0, 0, 0.02);">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="font-weight-bold">TOTAL CONSOLIDÉ</div>
                                                        <div class="font-weight-bold">
                                                            {{ number_format($caJour ?? 0, 0, ',', ' ') }}
                                                            {{ $devisePrincipale ?? 'USD' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top Produits - Pleine largeur -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">
                                                <i class="fas fa-trophy mr-2"></i>Top Produits
                                            </h5>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="refreshTopProducts()">
                                                <i class="fas fa-sync-alt mr-1"></i>
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-modern">
                                                    <thead>
                                                        <tr>
                                                            <th>Produit</th>
                                                            <th class="text-center">Vendus</th>
                                                            <th class="text-center">Chiffre d'Affaires</th>
                                                            <th class="text-center">Marge</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="top-products-body">
                                                        @forelse($topProduits as $produit)
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        @if ($produit->imageUrls)
                                                                            <img src="{{ $produit->imageUrls }}" class="product-img mr-3" alt="{{ $produit->nom_produit }}">
                                                                        @else
                                                                            <div class="product-img-placeholder mr-3">
                                                                                <i class="fas fa-box"></i>
                                                                            </div>
                                                                        @endif
                                                                        <div>
                                                                            <div class="font-weight-bold">{{ $produit->nom_produit }}</div>
                                                                            <small class="text-muted">{{ $produit->nom_categorie ?? 'Non catégorisé' }}</small>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-center">
                                                                    <span class="badge badge-primary">{{ $produit->total_vendu }}</span>
                                                                </td>
                                                                <td class="text-center font-weight-bold text-success">
                                                                    {{ number_format($produit->ca_generé, 0, ',', ' ') }}
                                                                    {{ $produit->devise ?? ($devisePrincipale ?? 'USD') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    <span class="badge badge-info">{{ number_format($produit->marge_moyenne, 1) }}%</span>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="4" class="text-center py-4">
                                                                    <div class="empty-state">
                                                                        <i class="fas fa-chart-bar"></i>
                                                                        <h5>Aucune vente</h5>
                                                                        <p>Aucune vente enregistrée sur les 30 derniers jours</p>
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

                            <!-- Alertes - Pleine largeur -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">
                                                <i class="fas fa-bell mr-2"></i>Alertes
                                            </h5>
                                            <span class="badge badge-danger" id="alertes-total">{{ $alertesTotal ?? 0 }}</span>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert-list" id="alertes-list">
                                                @php
                                                    $stockEpuise = $stockEpuise ?? 0;
                                                    $stockFaible = $stockFaible ?? 0;
                                                    $commandesAttente = $commandesAttente ?? 0;
                                                    $creditsEnRetard = $creditsEnRetard ?? 0;
                                                    $suggestionsCommandes = $suggestionsCommandes ?? 0;
                                                    $inventairesEnCours = $inventairesEnCours ?? 0;
                                                    $paiementsRetard = $paiementsRetard ?? 0;
                                                @endphp

                                                @if ($stockEpuise > 0)
                                                    <div class="alert-item alert-stock-epuise">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-exclamation-circle text-danger fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Stocks Épuisés</h6>
                                                                <p class="mb-1">{{ $stockEpuise }} produit(s) complètement en rupture de stock</p>
                                                                <small class="text-muted">Action urgente requise</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-danger">{{ $stockEpuise }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($stockFaible > 0)
                                                    <div class="alert-item alert-stock-faible">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Stocks Faibles</h6>
                                                                <p class="mb-1">{{ $stockFaible }} produit(s) sous le seuil minimal</p>
                                                                <small class="text-muted">Nécessite une attention</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-warning">{{ $stockFaible }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($commandesAttente > 0)
                                                    <div class="alert-item alert-commandes">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-clipboard-list text-primary fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Commandes en Attente</h6>
                                                                <p class="mb-1">{{ $commandesAttente }} commande(s) nécessitent un traitement</p>
                                                                <small class="text-muted">À traiter rapidement</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-primary">{{ $commandesAttente }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($creditsEnRetard > 0)
                                                    <div class="alert-item alert-credits">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-clock text-warning fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Crédits en Retard</h6>
                                                                <p class="mb-1">{{ $creditsEnRetard }} crédit(s) client(s) en retard de paiement</p>
                                                                <small class="text-muted">Relance nécessaire</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-warning">{{ $creditsEnRetard }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($suggestionsCommandes > 0)
                                                    <div class="alert-item alert-inventaire">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-boxes text-info fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Suggestions de Commandes</h6>
                                                                <p class="mb-1">{{ $suggestionsCommandes }} produit(s) à recommander automatiquement</p>
                                                                <small class="text-muted">Commande automatique suggérée</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-info">{{ $suggestionsCommandes }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($inventairesEnCours > 0)
                                                    <div class="alert-item alert-inventaire">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-clipboard-check text-purple fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Inventaires en Cours</h6>
                                                                <p class="mb-1">{{ $inventairesEnCours }} inventaire(s) en cours de réalisation</p>
                                                                <small class="text-muted">À finaliser</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-purple">{{ $inventairesEnCours }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($paiementsRetard > 0)
                                                    <div class="alert-item alert-paiements">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mr-3">
                                                                <i class="fas fa-money-bill-wave text-orange fa-lg"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1 font-weight-bold">Paiements Fournisseurs en Retard</h6>
                                                                <p class="mb-1">{{ $paiementsRetard }} paiement(s) fournisseur(s) en retard</p>
                                                                <small class="text-muted">Régularisation nécessaire</small>
                                                            </div>
                                                            <div class="ml-3">
                                                                <span class="badge badge-orange">{{ $paiementsRetard }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($stockEpuise == 0 && $stockFaible == 0 && $commandesAttente == 0 && $creditsEnRetard == 0 && $suggestionsCommandes == 0 && $inventairesEnCours == 0 && $paiementsRetard == 0)
                                                    <div class="empty-state py-4">
                                                        <i class="fas fa-check-circle text-success fa-2x mb-3"></i>
                                                        <h5 class="text-success">Aucune alerte</h5>
                                                        <p>Toutes les opérations sont à jour</p>
                                                    </div>
                                                @endif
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Variables globales pour les graphiques
        let performanceChart = null;
        let categoriesChart = null;
        let currentDevise = '{{ $devisePrincipale ?? "USD" }}';

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Tableau de bord chargé avec succès');
            
            // Initialiser les graphiques
            initializeCharts();
            
            // Initialiser les fonctionnalités interactives
            setupEventListeners();
            
            // Actualiser les données toutes les 2 minutes
            setInterval(refreshDashboardData, 120000);
        });

        function initializeCharts() {
            // Graphique de performance des ventes
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            performanceChart = new Chart(performanceCtx, {
                type: 'line',
                data: {
                    labels: @json($datesVentes ?? []),
                    datasets: [
                        {
                            label: `Chiffre d'Affaires (${currentDevise})`,
                            data: @json($caParJour ?? []),
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Nombre de Ventes',
                            data: @json($ventesParJour ?? []),
                            borderColor: '#2ecc71',
                            backgroundColor: 'rgba(46, 204, 113, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [2, 2]
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });

            // Graphique des ventes par catégorie
            const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
            
            // Préparer les données pour le graphique circulaire
            const categoriesData = @json($categoriesVentes ?? []);
            const labels = categoriesData.map(cat => cat.nom_categorie);
            const caData = categoriesData.map(cat => parseFloat(cat.chiffre_affaires));
            const ventesData = categoriesData.map(cat => parseInt(cat.total_ventes));

            // Générer des couleurs dynamiquement
            const backgroundColors = generateColors(caData.length);

            categoriesChart = new Chart(categoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: caData,
                        backgroundColor: backgroundColors,
                        borderWidth: 1,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${formatCurrency(value)} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        function setupEventListeners() {
            // Boutons de période pour le graphique de performance
            document.querySelectorAll('.chart-period-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const period = this.getAttribute('data-period');
                    
                    // Mettre à jour l'état actif
                    document.querySelectorAll('.chart-period-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Charger les données pour la période sélectionnée
                    loadPerformanceChartData(period);
                });
            });
        }

        function loadPerformanceChartData(period) {
            const button = event.target;
            const originalHtml = button.innerHTML;
            button.innerHTML = '<span class="loading-spinner"></span>';
            
            fetch(`/api/tableau-bord/chart-data?periode=${period}`)
                .then(response => response.json())
                .then(data => {
                    // Mettre à jour le graphique de performance
                    performanceChart.data.labels = data.labels;
                    performanceChart.data.datasets[0].data = data.datasets[0].data;
                    performanceChart.data.datasets[1].data = data.datasets[1].data;
                    performanceChart.update();
                    
                    button.innerHTML = originalHtml;
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    button.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
                    setTimeout(() => {
                        button.innerHTML = originalHtml;
                    }, 2000);
                });
        }

        function refreshDashboardData() {
            console.log('Actualisation des données du tableau de bord...');
            
            // Actualiser les KPIs
            fetch('/api/tableau-bord/kpis')
                .then(response => response.json())
                .then(data => {
                    updateKPIs(data);
                })
                .catch(error => console.error('Erreur KPIs:', error));

            // Actualiser les multi-devises
            fetch('/api/tableau-bord/multi-devises')
                .then(response => response.json())
                .then(data => {
                    updateMultiDevises(data);
                })
                .catch(error => console.error('Erreur multi-devises:', error));

            // Actualiser l'aperçu des taux de CA
            fetch('/api/tableau-bord/apercu-taux-ca')
                .then(response => response.json())
                .then(data => {
                    updateApercuTauxCA(data);
                })
                .catch(error => console.error('Erreur aperçu taux CA:', error));
        }

        function refreshTopProducts() {
            const button = event.target;
            const originalHtml = button.innerHTML;
            button.innerHTML = '<span class="loading-spinner"></span>';
            button.disabled = true;

            fetch('/api/tableau-bord/top-produits')
                .then(response => response.json())
                .then(data => {
                    let html = '';
                    data.forEach(produit => {
                        html += `
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        ${produit.imageUrls ? 
                                            `<img src="${produit.imageUrls}" class="product-img mr-3" alt="${produit.nom_produit}">` : 
                                            `<div class="product-img-placeholder mr-3"><i class="fas fa-box"></i></div>`
                                        }
                                        <div>
                                            <div class="font-weight-bold">${produit.nom_produit}</div>
                                            <small class="text-muted">${produit.nom_categorie || 'Non catégorisé'}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">${produit.total_vendu}</span>
                                </td>
                                <td class="text-center font-weight-bold text-success">
                                    ${new Intl.NumberFormat('fr-FR').format(produit.ca_generé)} ${produit.devise_principale || currentDevise}
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">${Number(produit.marge_moyenne).toFixed(1)}%</span>
                                </td>
                            </tr>
                        `;
                    });

                    if (html === '') {
                        html = `
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-chart-bar"></i>
                                        <h5>Aucune vente</h5>
                                        <p>Aucune vente enregistrée sur les 30 derniers jours</p>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }

                    document.getElementById('top-products-body').innerHTML = html;
                    button.innerHTML = originalHtml;
                    button.disabled = false;
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    button.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
                    setTimeout(() => {
                        button.innerHTML = originalHtml;
                        button.disabled = false;
                    }, 2000);
                });
        }

        function updateKPIs(data) {
            document.getElementById('kpi-ca').textContent = formatCurrency(data.caJour, data.devisePrincipale);
            document.getElementById('kpi-ventes').textContent = data.ventesJour;
            document.getElementById('kpi-stock-faible').textContent = data.stockFaible;
            document.getElementById('kpi-valeur-stock').textContent = formatCurrency(data.valeurStock, data.devisePrincipale);
            updateEvolution('kpi-evolution-ca', data.evolutionCA);
            updateEvolution('kpi-evolution-ventes', data.evolutionVentes);
        }

        function updateMultiDevises(data) {
            const container = document.querySelector('.multi-devise-card .card-body');
            let html = '';

            if (data.tableauMultiDevises && data.tableauMultiDevises.length > 0) {
                data.tableauMultiDevises.forEach(devise => {
                    html += `
                        <div class="devise-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <span class="devise-symbole">${devise.symbole}</span>
                                    <div>
                                        <div class="font-weight-bold">${devise.code}</div>
                                        <small class="devise-nombre">${devise.nombre_ventes} ventes</small>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="devise-montant">
                                        ${new Intl.NumberFormat('fr-FR').format(devise.ca_total)} ${devise.code}
                                    </div>
                                    <small class="devise-nombre">
                                        Taux: ${Number(devise.taux_moyen).toFixed(4)}
                                    </small>
                                </div>
                            </div>
                        </div>
                    `;
                });

                // Total consolidé
                const totalCA = data.tableauMultiDevises.reduce((sum, devise) => sum + (devise.ca_total * devise.taux_moyen), 0);
                html += `
                    <div class="devise-item" style="background: rgba(0, 0, 0, 0.02);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="font-weight-bold">TOTAL CONSOLIDÉ</div>
                            <div class="font-weight-bold">
                                ${new Intl.NumberFormat('fr-FR').format(totalCA)} ${data.devisePrincipale}
                            </div>
                        </div>
                    </div>
                `;
            } else {
                html = `
                    <div class="devise-item text-center py-4">
                        <i class="fas fa-money-bill-wave fa-2x mb-2 opacity-50"></i>
                        <p class="mb-0">Aucune vente aujourd'hui</p>
                    </div>
                `;
            }

            container.innerHTML = html;
        }

        function updateApercuTauxCA(data) {
            document.getElementById('taux-ca-jour').textContent = new Intl.NumberFormat('fr-FR').format(
                data.jour.reduce((sum, item) => sum + (item.ca_total || 0), 0)
            );
            document.getElementById('taux-ca-semaine').textContent = new Intl.NumberFormat('fr-FR').format(
                data.semaine.reduce((sum, item) => sum + (item.ca_total || 0), 0)
            );
            document.getElementById('taux-ca-mois').textContent = new Intl.NumberFormat('fr-FR').format(
                data.mois.reduce((sum, item) => sum + (item.ca_total || 0), 0)
            );
            document.getElementById('taux-ca-annee').textContent = new Intl.NumberFormat('fr-FR').format(
                data.annee.reduce((sum, item) => sum + (item.ca_total || 0), 0)
            );
        }

        function formatCurrency(amount, devise = 'USD') {
            return new Intl.NumberFormat('fr-FR').format(amount) + ' ' + devise;
        }

        function updateEvolution(elementId, evolution) {
            const element = document.getElementById(elementId);
            if (element) {
                const isPositive = evolution >= 0;
                element.className = `kpi-evolution ${isPositive ? 'evolution-positive' : 'evolution-negative'}`;
                element.innerHTML = `<i class="fas fa-arrow-${isPositive ? 'up' : 'down'} mr-1"></i>${Math.abs(evolution)}% vs hier`;
            }
        }

        function generateColors(count) {
            const colors = [
                '#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6',
                '#1abc9c', '#d35400', '#c0392b', '#16a085', '#8e44ad',
                '#27ae60', '#2980b9', '#f1c40f', '#e67e22', '#34495e'
            ];
            return colors.slice(0, count);
        }

        function showNotification(message, type = 'info') {
            // Créer une notification toast simple
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
            toast.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            `;
            
            document.body.appendChild(toast);
            
            // Supprimer automatiquement après 3 secondes
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 3000);
        }

        // Fonction pour gérer les erreurs de chargement des images
        document.addEventListener('error', function(e) {
            if (e.target.tagName === 'IMG') {
                e.target.style.display = 'none';
                const placeholder = document.createElement('div');
                placeholder.className = 'product-img-placeholder';
                placeholder.innerHTML = '<i class="fas fa-box"></i>';
                e.target.parentNode.insertBefore(placeholder, e.target);
                e.target.remove();
            }
        }, true);
    </script>
@endpush