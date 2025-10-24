@extends('base')

@section('title')
    {{ isset($paramSystem) ? 'Modifier Paramètres Système' : 'Configuration Système' }} - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .is-valid {
            border-color: #28a745 !important;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .form-text.text-danger {
            font-size: 0.8rem;
            margin-top: 5px;
        }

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

        .color-preview {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: inline-block;
            margin-right: 10px;
            border: 1px solid #ddd;
        }

        .image-preview {
            max-width: 200px;
            max-height: 100px;
            margin-top: 10px;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            padding: 5px;
        }

        .section-title {
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #2c3e50;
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
                                                <p class="text-muted mb-0">Configuration générale de la plateforme KinBiz
                                                </p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}"
                                                        class="text-muted">Administration Système</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span
                                                        class="text-primary">{{ isset($paramSystem) ? 'Modifier Paramètres' : 'Configuration Système' }}</span>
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
                                                <i class="fas fa-{{ isset($paramSystem) ? 'edit' : 'cogs' }} mr-2"></i>
                                                {{ isset($paramSystem) ? 'Modifier les Paramètres Système' : 'Configuration de la Plateforme' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <form
                                                action="{{ isset($paramSystem) ? route('admin.paramSystem.update', $paramSystem->id) : route('admin.paramSystem.store') }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @if (isset($paramSystem))
                                                    @method('PUT')
                                                @endif

                                                <!-- Section 1: Informations de la plateforme -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-info-circle mr-2"></i>Informations de la Plateforme
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="nom_plateforme" class="form-label">Nom de la
                                                                    plateforme *</label>
                                                                <input type="text"
                                                                    placeholder="Ex: KinBiz, MonBusiness..."
                                                                    name="nom_plateforme"
                                                                    value="{{ old('nom_plateforme', $paramSystem->nom_plateforme ?? '') }}"
                                                                    class="form-control" id="nom_plateforme" required />

                                                                @error('nom_plateforme')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="slogan" class="form-label">Slogan</label>
                                                                <input type="text"
                                                                    placeholder="Ex: Votre solution de gestion complète..."
                                                                    name="slogan"
                                                                    value="{{ old('slogan', $paramSystem->slogan ?? '') }}"
                                                                    class="form-control" id="slogan" />

                                                                @error('slogan')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="version" class="form-label">Version *</label>
                                                                <input type="text" placeholder="Ex: 1.0.0, 2.1.3..."
                                                                    name="version"
                                                                    value="{{ old('version', $paramSystem->version ?? '') }}"
                                                                    class="form-control" id="version" required />

                                                                @error('version')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="description_plateforme"
                                                                    class="form-label">Description</label>
                                                                <textarea placeholder="Description de votre plateforme..." name="description_plateforme" class="form-control"
                                                                    id="description_plateforme" rows="3">{{ old('description_plateforme', $paramSystem->description_plateforme ?? '') }}</textarea>

                                                                @error('description_plateforme')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 2: Informations de contact -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-address-book mr-2"></i>Informations de Contact
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="email_contact" class="form-label">Email de
                                                                    contact</label>
                                                                <input type="email"
                                                                    placeholder="Ex: contact@votresite.com"
                                                                    name="email_contact"
                                                                    value="{{ old('email_contact', $paramSystem->email_contact ?? '') }}"
                                                                    class="form-control" id="email_contact" />

                                                                @error('email_contact')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="telephone_contact"
                                                                    class="form-label">Téléphone de contact</label>
                                                                <input type="text" placeholder="Ex: +243 81 12 34 567"
                                                                    name="telephone_contact"
                                                                    value="{{ old('telephone_contact', $paramSystem->telephone_contact ?? '') }}"
                                                                    class="form-control" id="telephone_contact" />

                                                                @error('telephone_contact')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="site_web" class="form-label">Site web</label>
                                                                <input type="url"
                                                                    placeholder="Ex: https://votresite.com"
                                                                    name="site_web"
                                                                    value="{{ old('site_web', $paramSystem->site_web ?? '') }}"
                                                                    class="form-control" id="site_web" />

                                                                @error('site_web')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="adresse_physique" class="form-label">Adresse
                                                                    physique</label>
                                                                <textarea placeholder="Adresse complète de votre entreprise..." name="adresse_physique" class="form-control"
                                                                    id="adresse_physique" rows="3">{{ old('adresse_physique', $paramSystem->adresse_physique ?? '') }}</textarea>

                                                                @error('adresse_physique')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 3: Configuration business -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-chart-line mr-2"></i>Configuration Business
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="devise_par_defaut" class="form-label">Devise
                                                                    par défaut *</label>
                                                                <input type="text" placeholder="Ex: USD, EUR, CDF..."
                                                                    name="devise_par_defaut"
                                                                    value="{{ old('devise_par_defaut', $paramSystem->devise_par_defaut ?? '') }}"
                                                                    class="form-control text-uppercase"
                                                                    id="devise_par_defaut" maxlength="3" required />

                                                                <div class="form-text">
                                                                    Code devise à 3 lettres (USD, EUR, etc.)
                                                                </div>

                                                                @error('devise_par_defaut')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="fuseau_horaire" class="form-label">Fuseau
                                                                    horaire *</label>
                                                                <select name="fuseau_horaire" class="form-control"
                                                                    id="fuseau_horaire" required>
                                                                    <option value="Africa/Kinshasa"
                                                                        {{ old('fuseau_horaire', $paramSystem->fuseau_horaire ?? '') == 'Africa/Kinshasa' ? 'selected' : '' }}>
                                                                        Afrique/Kinshasa</option>
                                                                    <option value="Africa/Lubumbashi"
                                                                        {{ old('fuseau_horaire', $paramSystem->fuseau_horaire ?? '') == 'Africa/Lubumbashi' ? 'selected' : '' }}>
                                                                        Afrique/Lubumbashi</option>
                                                                    <option value="Europe/Paris"
                                                                        {{ old('fuseau_horaire', $paramSystem->fuseau_horaire ?? '') == 'Europe/Paris' ? 'selected' : '' }}>
                                                                        Europe/Paris</option>
                                                                    <option value="UTC"
                                                                        {{ old('fuseau_horaire', $paramSystem->fuseau_horaire ?? '') == 'UTC' ? 'selected' : '' }}>
                                                                        UTC</option>
                                                                </select>

                                                                @error('fuseau_horaire')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="format_date" class="form-label">Format de date
                                                                    *</label>
                                                                <select name="format_date" class="form-control"
                                                                    id="format_date" required>
                                                                    <option value="d/m/Y"
                                                                        {{ old('format_date', $paramSystem->format_date ?? '') == 'd/m/Y' ? 'selected' : '' }}>
                                                                        JJ/MM/AAAA</option>
                                                                    <option value="m/d/Y"
                                                                        {{ old('format_date', $paramSystem->format_date ?? '') == 'm/d/Y' ? 'selected' : '' }}>
                                                                        MM/JJ/AAAA</option>
                                                                    <option value="Y-m-d"
                                                                        {{ old('format_date', $paramSystem->format_date ?? '') == 'Y-m-d' ? 'selected' : '' }}>
                                                                        AAAA-MM-JJ</option>
                                                                </select>

                                                                @error('format_date')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="langue_par_defaut" class="form-label">Langue
                                                                    par défaut *</label>
                                                                <select name="langue_par_defaut" class="form-control"
                                                                    id="langue_par_defaut" required>
                                                                    <option value="fr"
                                                                        {{ old('langue_par_defaut', $paramSystem->langue_par_defaut ?? '') == 'fr' ? 'selected' : '' }}>
                                                                        Français</option>
                                                                    <option value="en"
                                                                        {{ old('langue_par_defaut', $paramSystem->langue_par_defaut ?? '') == 'en' ? 'selected' : '' }}>
                                                                        English</option>
                                                                </select>

                                                                @error('langue_par_defaut')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 4: Paramètres financiers -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-money-bill-wave mr-2"></i>Paramètres Financiers
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label for="taux_tva" class="form-label">Taux TVA
                                                                    (%)</label>
                                                                <input type="number" placeholder="Ex: 16.00"
                                                                    name="taux_tva"
                                                                    value="{{ old('taux_tva', $paramSystem->taux_tva ?? '') }}"
                                                                    class="form-control" id="taux_tva" step="0.01"
                                                                    min="0" max="100" />

                                                                <div class="form-text">
                                                                    Taux de TVA appliqué par défaut
                                                                </div>

                                                                @error('taux_tva')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label for="seuil_alerte_stock" class="form-label">Seuil
                                                                    alerte stock</label>
                                                                <input type="number" placeholder="Ex: 5"
                                                                    name="seuil_alerte_stock"
                                                                    value="{{ old('seuil_alerte_stock', $paramSystem->seuil_alerte_stock ?? '') }}"
                                                                    class="form-control" id="seuil_alerte_stock"
                                                                    min="1" />

                                                                <div class="form-text">
                                                                    Seuil minimal pour alerte stock faible
                                                                </div>

                                                                @error('seuil_alerte_stock')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label for="marge_beneficiaire_min"
                                                                    class="form-label">Marge bénéficiaire min (%)</label>
                                                                <input type="number" placeholder="Ex: 20.00"
                                                                    name="marge_beneficiaire_min"
                                                                    value="{{ old('marge_beneficiaire_min', $paramSystem->marge_beneficiaire_min ?? '') }}"
                                                                    class="form-control" id="marge_beneficiaire_min"
                                                                    step="0.01" min="0" max="100" />

                                                                <div class="form-text">
                                                                    Marge bénéficiaire minimum recommandée
                                                                </div>

                                                                @error('marge_beneficiaire_min')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 5: Logo et apparence -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-palette mr-2"></i>Logo et Apparence
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="logo_plateforme" class="form-label">Logo de la
                                                                    plateforme</label>
                                                                <input type="file" name="logo_plateforme"
                                                                    class="form-control" id="logo_plateforme"
                                                                    accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml" />

                                                                <div class="form-text">
                                                                    Formats: JPEG, PNG, JPG, GIF, SVG (max 2MB)
                                                                </div>

                                                                @if (isset($paramSystem) && $paramSystem->logo_plateforme)
                                                                    <div class="mt-2">
                                                                        <img src="{{ asset('storage/' . $paramSystem->logo_plateforme) }}"
                                                                            alt="Logo actuel" class="image-preview"
                                                                            id="logo-preview">
                                                                    </div>
                                                                @endif

                                                                @error('logo_plateforme')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <!-- Pour la couleur principale -->
                                                            <div class="mb-3">
                                                                <label for="couleur_principale" class="form-label">Couleur
                                                                    principale</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text">#</span>
                                                                    <input type="text" placeholder="1ed760 ou #1ed760"
                                                                        name="couleur_principale"
                                                                        value="{{ old('couleur_principale', isset($paramSystem) && $paramSystem->couleur_principale ? str_replace('#', '', $paramSystem->couleur_principale) : '3498db') }}"
                                                                        class="form-control" id="couleur_principale"
                                                                        maxlength="7"
                                                                        oninput="mettreAJourCouleur('principale')" />
                                                                    <span class="input-group-text">
                                                                        <div class="color-preview"
                                                                            id="preview-couleur-principale"
                                                                            style="background-color: {{ old('couleur_principale', $paramSystem->couleur_principale ?? '#3498db') }}">
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                                <div class="form-text">
                                                                    Couleur principale au format hexadécimal (avec ou sans
                                                                    #)
                                                                </div>
                                                                @error('couleur_principale')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="favicon_plateforme"
                                                                    class="form-label">Favicon</label>
                                                                <input type="file" name="favicon_plateforme"
                                                                    class="form-control" id="favicon_plateforme"
                                                                    accept="image/x-icon,image/png,image/jpg,image/gif,image/svg+xml" />

                                                                <div class="form-text">
                                                                    Formats: ICO, PNG, JPG, GIF, SVG (max 1MB)
                                                                </div>

                                                                @if (isset($paramSystem) && $paramSystem->favicon_plateforme)
                                                                    <div class="mt-2">
                                                                        <img src="{{ asset('storage/' . $paramSystem->favicon_plateforme) }}"
                                                                            alt="Favicon actuel" class="image-preview"
                                                                            id="favicon-preview">
                                                                    </div>
                                                                @endif

                                                                @error('favicon_plateforme')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <!-- Pour la couleur secondaire -->
                                                            <div class="mb-3">
                                                                <label for="couleur_secondaire" class="form-label">Couleur
                                                                    secondaire</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text">#</span>
                                                                    <input type="text" placeholder="2ecc71 ou #2ecc71"
                                                                        name="couleur_secondaire"
                                                                        value="{{ old('couleur_secondaire', isset($paramSystem) && $paramSystem->couleur_secondaire ? str_replace('#', '', $paramSystem->couleur_secondaire) : '2ecc71') }}"
                                                                        class="form-control" id="couleur_secondaire"
                                                                        maxlength="7"
                                                                        oninput="mettreAJourCouleur('secondaire')" />
                                                                    <span class="input-group-text">
                                                                        <div class="color-preview"
                                                                            id="preview-couleur-secondaire"
                                                                            style="background-color: {{ old('couleur_secondaire', $paramSystem->couleur_secondaire ?? '#2ecc71') }}">
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                                <div class="form-text">
                                                                    Couleur secondaire au format hexadécimal (avec ou sans
                                                                    #)
                                                                </div>
                                                                @error('couleur_secondaire')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 6: Sécurité et accès -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-shield-alt mr-2"></i>Sécurité et Accès
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="duree_session" class="form-label">Durée de
                                                                    session (minutes)</label>
                                                                <input type="number" placeholder="Ex: 120"
                                                                    name="duree_session"
                                                                    value="{{ old('duree_session', $paramSystem->duree_session ?? '') }}"
                                                                    class="form-control" id="duree_session"
                                                                    min="5" max="480" />

                                                                <div class="form-text">
                                                                    Durée avant déconnexion automatique (5-480 min)
                                                                </div>

                                                                @error('duree_session')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="tentatives_connexion"
                                                                    class="form-label">Tentatives de connexion</label>
                                                                <input type="number" placeholder="Ex: 3"
                                                                    name="tentatives_connexion"
                                                                    value="{{ old('tentatives_connexion', $paramSystem->tentatives_connexion ?? '') }}"
                                                                    class="form-control" id="tentatives_connexion"
                                                                    min="1" max="10" />

                                                                <div class="form-text">
                                                                    Nombre de tentatives avant blocage (1-10)
                                                                </div>

                                                                @error('tentatives_connexion')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="maintenance_mode" id="maintenance_mode"
                                                                        value="1"
                                                                        {{ old('maintenance_mode', $paramSystem->maintenance_mode ?? false) ? 'checked' : '' }}>
                                                                    <label class="form-check-label"
                                                                        for="maintenance_mode">
                                                                        <strong>Mode maintenance</strong>
                                                                    </label>
                                                                </div>
                                                                <div class="form-text">
                                                                    Activer pour mettre le site en maintenance
                                                                </div>
                                                            </div>

                                                            <div class="mb-3" id="message-maintenance-field"
                                                                style="{{ old('maintenance_mode', $paramSystem->maintenance_mode ?? false) ? '' : 'display: none;' }}">
                                                                <label for="message_maintenance"
                                                                    class="form-label">Message de maintenance</label>
                                                                <textarea placeholder="Message à afficher aux utilisateurs pendant la maintenance..." name="message_maintenance"
                                                                    class="form-control" id="message_maintenance" rows="3">{{ old('message_maintenance', $paramSystem->message_maintenance ?? '') }}</textarea>

                                                                @error('message_maintenance')
                                                                    <div class="error text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Section 7: Paramètres notifications -->
                                                <div class="mb-4">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-bell mr-2"></i>Paramètres de Notifications
                                                    </h4>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="notifier_stock_faible"
                                                                        id="notifier_stock_faible" value="1"
                                                                        {{ old('notifier_stock_faible', $paramSystem->notifier_stock_faible ?? true) ? 'checked' : '' }}>
                                                                    <label class="form-check-label"
                                                                        for="notifier_stock_faible">
                                                                        <strong>Alertes stock faible</strong>
                                                                    </label>
                                                                </div>
                                                                <div class="form-text">
                                                                    Notifier quand le stock est faible
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="notifier_stock_epuise"
                                                                        id="notifier_stock_epuise" value="1"
                                                                        {{ old('notifier_stock_epuise', $paramSystem->notifier_stock_epuise ?? true) ? 'checked' : '' }}>
                                                                    <label class="form-check-label"
                                                                        for="notifier_stock_epuise">
                                                                        <strong>Alertes stock épuisé</strong>
                                                                    </label>
                                                                </div>
                                                                <div class="form-text">
                                                                    Notifier quand le stock est épuisé
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="notifier_ventes_journalieres"
                                                                        id="notifier_ventes_journalieres" value="1"
                                                                        {{ old('notifier_ventes_journalieres', $paramSystem->notifier_ventes_journalieres ?? true) ? 'checked' : '' }}>
                                                                    <label class="form-check-label"
                                                                        for="notifier_ventes_journalieres">
                                                                        <strong>Rapports ventes quotidiennes</strong>
                                                                    </label>
                                                                </div>
                                                                <div class="form-text">
                                                                    Envoyer un rapport des ventes du jour
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Boutons d'action -->
                                                <div class="row mt-4">
                                                    <div class="col-12">
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.system.dashboard') }}"
                                                                class="btn btn-secondary">
                                                                <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de
                                                                bord
                                                            </a>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i
                                                                    class="fa-solid fa-{{ isset($paramSystem) ? 'save' : 'plus' }} mr-1"></i>
                                                                {{ isset($paramSystem) ? 'Modifier les paramètres' : 'Créer la configuration' }}
                                                            </button>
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
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    // Mise à jour des prévisualisations de couleurs
    function mettreAJourCouleur(type) {
        const input = document.getElementById('couleur_' + type);
        const preview = document.getElementById('preview-couleur-' + type);
        let value = input.value;
        
        // Nettoyer la valeur (enlever le # si présent)
        const valeurNette = value.replace('#', '');
        
        // Mettre à jour la prévisualisation si valide
        if (/^[0-9A-Fa-f]{6}$/i.test(valeurNette)) {
            preview.style.backgroundColor = '#' + valeurNette;
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            preview.style.backgroundColor = '#f8f9fa';
            input.classList.remove('is-valid');
            if (value.length > 0) {
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        }
    }

    // Fonction utilitaire pour valider une couleur hexadécimale
    function validerCouleurHex(couleur) {
        const valeurNette = couleur.replace('#', '');
        return /^[0-9A-Fa-f]{6}$/i.test(valeurNette);
    }

    // Gestion du mode maintenance
    function gererModeMaintenance() {
        const maintenanceMode = document.getElementById('maintenance_mode');
        const messageField = document.getElementById('message-maintenance-field');
        
        if (maintenanceMode.checked) {
            messageField.style.display = 'block';
        } else {
            messageField.style.display = 'none';
        }
    }

    // Prévisualisation des images
    function previewImage(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }

    // Écouteurs d'événements
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les couleurs
        mettreAJourCouleur('principale');
        mettreAJourCouleur('secondaire');
        gererModeMaintenance();
        
        // Écouter les changements de couleurs
        document.getElementById('couleur_principale').addEventListener('input', function() {
            mettreAJourCouleur('principale');
        });
        
        document.getElementById('couleur_secondaire').addEventListener('input', function() {
            mettreAJourCouleur('secondaire');
        });
        
        // Mode maintenance
        document.getElementById('maintenance_mode').addEventListener('change', gererModeMaintenance);
        
        // Prévisualisation images
        document.getElementById('logo_plateforme').addEventListener('change', function() {
            previewImage(this, 'logo-preview');
        });
        
        document.getElementById('favicon_plateforme').addEventListener('change', function() {
            previewImage(this, 'favicon-preview');
        });

        // Conversion devise en majuscules
        document.getElementById('devise_par_defaut').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });

    // Validation avant soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        let hasErrors = false;
        const errorMessages = [];
        
        // Validation devise
        const deviseParDefaut = document.getElementById('devise_par_defaut').value;
        if (deviseParDefaut.length !== 3) {
            errorMessages.push('La devise par défaut doit contenir exactement 3 caractères.');
            hasErrors = true;
        }
        
        // Validation couleurs
        const couleurPrincipale = document.getElementById('couleur_principale').value;
        const couleurSecondaire = document.getElementById('couleur_secondaire').value;
        
        if (couleurPrincipale && !validerCouleurHex(couleurPrincipale)) {
            errorMessages.push('La couleur principale doit être au format hexadécimal (6 caractères). Ex: 1ed760 ou #1ed760');
            hasErrors = true;
        }
        
        if (couleurSecondaire && !validerCouleurHex(couleurSecondaire)) {
            errorMessages.push('La couleur secondaire doit être au format hexadécimal (6 caractères). Ex: 2ecc71 ou #2ecc71');
            hasErrors = true;
        }
        
        if (hasErrors) {
            e.preventDefault();
            alert('Veuillez corriger les erreurs suivantes :\n\n' + errorMessages.join('\n'));
        }
    });
</script>
@endpush