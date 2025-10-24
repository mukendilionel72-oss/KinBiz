@extends('base')

@section('title')
    {{ isset($devise) ? 'Modifier Devise - ' . $devise->code_devise : 'Nouvelle Devise' }} - KinBiz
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

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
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

        .devise-preview {
            background: #f8f9fa;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .preview-example {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .taux-change-info {
            background: #e8f4fd;
            border: 1px solid #b8daff;
            border-radius: 6px;
            padding: 10px 15px;
            margin-top: 10px;
            font-size: 0.85rem;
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
                                                <p class="text-muted mb-0">Interface de gestion centralisée des devises et taux de change</p>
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
                                                    <span class="text-primary">{{ isset($devise) ? 'Modifier Devise' : 'Nouvelle Devise' }}</span>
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
                                                <i class="fas fa-{{ isset($devise) ? 'edit' : 'money-bill-wave' }} mr-2"></i>
                                                {{ isset($devise) ? 'Modifier la Devise' : 'Créer une Nouvelle Devise' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ isset($devise) ? route('admin.devise.update', $devise->id) : route('admin.devise.store') }}" method="POST" id="deviseForm">
                                                @csrf
                                                @if (isset($devise))
                                                    @method('PUT')
                                                @endif

                                                <div class="row">
                                                    <!-- Colonne de gauche - Informations de base -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="code_devise" class="form-label">Code Devise *</label>
                                                            <input type="text" 
                                                                placeholder="Ex: USD, EUR, XOF..." 
                                                                name="code_devise" 
                                                                value="{{ old('code_devise', $devise->code_devise ?? '') }}" 
                                                                class="form-control text-uppercase" 
                                                                id="code_devise" 
                                                                maxlength="3"
                                                                required 
                                                                oninput="majusculesAuto(this)" />
                                                            
                                                            <div class="form-text">
                                                                Code ISO à 3 lettres. Saisissez en minuscules, conversion automatique en majuscules.
                                                            </div>

                                                            @error('code_devise')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nom_devise" class="form-label">Libellé de la devise *</label>
                                                            <input type="text" 
                                                                placeholder="Ex: Dollar Américain, Euro, Franc CFA..." 
                                                                name="nom_devise" 
                                                                value="{{ old('nom_devise', $devise->nom_devise ?? '') }}" 
                                                                class="form-control" 
                                                                id="nom_devise" 
                                                                required />
                                                            
                                                            @error('nom_devise')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="symbole" class="form-label">Symbole *</label>
                                                            <input type="text" 
                                                                placeholder="Ex: $, €, CFA..." 
                                                                name="symbole" 
                                                                value="{{ old('symbole', $devise->symbole ?? '') }}" 
                                                                class="form-control" 
                                                                id="symbole" 
                                                                required />
                                                            
                                                            <div class="form-text">
                                                                Symbole monétaire utilisé pour l'affichage (ex: $ pour USD).
                                                            </div>

                                                            @error('symbole')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Colonne de droite - Configuration -->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="taux_change" class="form-label">Taux de change *</label>
                                                            <input type="number" 
                                                                placeholder="Ex: 1.0000, 655.9570, 23000.0000..." 
                                                                name="taux_change" 
                                                                value="{{ old('taux_change', $devise->taux_change ?? '') }}" 
                                                                class="form-control" 
                                                                id="taux_change" 
                                                                step="0.0001"
                                                                min="0.0001"
                                                                required />
                                                            
                                                            <div class="form-text">
                                                                Taux de conversion par rapport à la devise de référence. Utilisez le point comme séparateur décimal.
                                                            </div>

                                                            <!-- Information sur le taux de change -->
                                                            <div class="taux-change-info" id="taux-change-info">
                                                                <i class="fas fa-info-circle mr-2"></i>
                                                                <span id="taux-change-message">
                                                                    Taux de change modifiable pour toutes les devises
                                                                </span>
                                                            </div>

                                                            @error('taux_change')
                                                                <div class="error text-danger">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <!-- Aperçu de la devise -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Aperçu de l'affichage</label>
                                                            <div class="devise-preview">
                                                                <div class="preview-example" id="preview-devise">
                                                                    <span id="preview-symbole">{{ $devise->symbole ?? '$' }}</span>
                                                                    <span id="preview-montant">100.00</span>
                                                                    <span id="preview-code"> ({{ $devise->code_devise ?? 'USD' }})</span>
                                                                </div>
                                                                <div class="text-muted small mt-2" id="preview-description">
                                                                    {{ $devise->nom_devise ?? 'Dollar Américain' }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Options de configuration -->
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <div class="form-check form-switch">
                                                                        <input class="form-check-input" 
                                                                            type="checkbox" 
                                                                            name="est_devise_base" 
                                                                            id="est_devise_base" 
                                                                            value="1"
                                                                            {{ old('est_devise_base', $devise->est_devise_base ?? false) ? 'checked' : '' }}
                                                                            onchange="gererDeviseBase()">
                                                                        <label class="form-check-label" for="est_devise_base">
                                                                            <strong>Devise de référence</strong>
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-text">
                                                                        Définir comme devise principale du système
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <div class="form-check form-switch">
                                                                        <input class="form-check-input" 
                                                                            type="checkbox" 
                                                                            name="est_active" 
                                                                            id="est_active" 
                                                                            value="1"
                                                                            {{ old('est_active', $devise->est_active ?? true) ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="est_active">
                                                                            <strong>Devise active</strong>
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-text">
                                                                        Disponible pour les transactions
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Informations sur la devise de référence -->
                                                <div id="devise-base-info" class="alert alert-info mt-3" style="display: none;">
                                                    <i class="fas fa-info-circle mr-2"></i>
                                                    <strong>Information :</strong> Cette devise sera définie comme référence du système. 
                                                    Toutes les autres devises seront automatiquement définies comme secondaires.
                                                </div>

                                                <!-- Boutons d'action -->
                                                <div class="row mt-4">
                                                    <div class="col-12">
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.system.dashboard') }}" class="btn btn-secondary">
                                                                <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
                                                            </a>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fa-solid fa-{{ isset($devise) ? 'save' : 'plus' }} mr-1"></i>
                                                                {{ isset($devise) ? 'Modifier la devise' : 'Créer la devise' }}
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
                                            <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Guide de configuration</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Codes devises courants :</h6>
                                                    <ul class="small pl-3 mb-3">
                                                        <li><strong>USD</strong> - Dollar Américain ($)</li>
                                                        <li><strong>EUR</strong> - Euro (€)</li>
                                                        <li><strong>XOF</strong> - Franc CFA (CFA)</li>
                                                        <li><strong>GBP</strong> - Livre Sterling (£)</li>
                                                        <li><strong>JPY</strong> - Yen Japonais (¥)</li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Recommandations :</h6>
                                                    <ul class="small pl-3">
                                                        <li>Une seule devise peut être définie comme référence</li>
                                                        <li>Le taux de change doit être positif (min: 0.0001)</li>
                                                        <li>Utilisez 4 décimales pour les taux de change</li>
                                                        <li>Les codes devises doivent être uniques</li>
                                                        <li>La devise de référence peut avoir n'importe quel taux de change</li>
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
        // Conversion automatique en majuscules
        function majusculesAuto(input) {
            input.value = input.value.toUpperCase();
            mettreAJourApercu();
        }

        // Mise à jour de l'aperçu en temps réel
        function mettreAJourApercu() {
            const code = document.getElementById('code_devise').value || 'USD';
            const symbole = document.getElementById('symbole').value || '$';
            const nom = document.getElementById('nom_devise').value || 'Dollar Américain';
            
            document.getElementById('preview-symbole').textContent = symbole;
            document.getElementById('preview-code').textContent = ' (' + code + ')';
            document.getElementById('preview-description').textContent = nom;
        }

        // Gestion de la devise de base
        function gererDeviseBase() {
            const estDeviseBase = document.getElementById('est_devise_base').checked;
            const infoDiv = document.getElementById('devise-base-info');
            const tauxChangeInput = document.getElementById('taux_change');
            const tauxChangeInfo = document.getElementById('taux-change-info');
            const tauxChangeMessage = document.getElementById('taux-change-message');
            
            if (estDeviseBase) {
                infoDiv.style.display = 'block';
                // NE PAS verrouiller le taux de change ni le forcer à 1.0000
                tauxChangeInput.readOnly = false;
                tauxChangeInfo.style.display = 'block';
                tauxChangeMessage.innerHTML = '<i class="fas fa-star mr-2"></i>Cette devise sera la référence du système';
                tauxChangeInfo.className = 'taux-change-info alert alert-warning';
            } else {
                infoDiv.style.display = 'none';
                tauxChangeInput.readOnly = false;
                tauxChangeInfo.style.display = 'block';
                tauxChangeMessage.innerHTML = '<i class="fas fa-info-circle mr-2"></i>Taux de change modifiable';
                tauxChangeInfo.className = 'taux-change-info alert alert-info';
            }
        }

        // Écouteurs d'événements pour la mise à jour en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser l'aperçu
            mettreAJourApercu();
            gererDeviseBase();
            
            // Écouter les changements
            document.getElementById('code_devise').addEventListener('input', mettreAJourApercu);
            document.getElementById('symbole').addEventListener('input', mettreAJourApercu);
            document.getElementById('nom_devise').addEventListener('input', mettreAJourApercu);
            document.getElementById('est_devise_base').addEventListener('change', gererDeviseBase);
            
            // Validation du taux de change
            document.getElementById('taux_change').addEventListener('input', function() {
                const valeur = parseFloat(this.value);
                if (valeur < 0.0001) {
                    this.setCustomValidity('Le taux de change doit être au moins 0.0001');
                } else {
                    this.setCustomValidity('');
                }
            });
        });

        // Validation avant soumission
        document.getElementById('deviseForm').addEventListener('submit', function(e) {
            const codeDevise = document.getElementById('code_devise').value;
            const tauxChange = document.getElementById('taux_change').value;
            
            if (codeDevise.length !== 3) {
                e.preventDefault();
                alert('Le code devise doit contenir exactement 3 caractères.');
                return;
            }
            
            if (parseFloat(tauxChange) < 0.0001) {
                e.preventDefault();
                alert('Le taux de change doit être un nombre positif d\'au moins 0.0001.');
                return;
            }
        });
    </script>
@endpush