@extends('base')

@section('title')
    {{ isset($categorie) ? 'Modifier Catégorie' : 'Nouvelle Catégorie' }} - KinBiz
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

        .is-invalid {
            border-color: #dc3545;
        }

        .error {
            font-size: 0.875rem;
            margin-top: 5px;
            color: #dc3545;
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

        .select2-container--default .select2-selection--single {
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            height: 38px;
        }

        .select2-container--default .select2-selection--single:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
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
                                                    Console d'Administration
                                                </h5>
                                                <p class="text-muted mb-0">Interface de gestion des catégories</p>
                                            </div>
                                            <ul class="breadcrumb pt-4">
                                                <li class="breadcrumb-item">
                                                    <a href="/">
                                                        <i class="fas fa-home text-primary"></i>
                                                    </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('admin.system.dashboard') }}"
                                                        class="text-muted">Tableau de bord</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <span class="text-primary">{{ isset($categorie) ? 'Modifier Catégorie' : 'Nouvelle Catégorie' }}</span>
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

                            <!-- Affichage des erreurs de validation -->
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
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
                                                <i class="fas fa-{{ isset($categorie) ? 'edit' : 'plus' }} mr-2"></i>
                                                {{ isset($categorie) ? 'Modifier la Catégorie' : 'Nouvelle Catégorie' }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <form
                                                        action="{{ isset($categorie) ? route('admin.categorie.update', $categorie->id) : route('admin.categorie.store') }}"
                                                        method="POST">
                                                        @csrf
                                                        @if (isset($categorie))
                                                            @method('PUT')
                                                        @endif
                                                        
                                                        <div class="mb-3">
                                                            <label for="utilisateur_id" class="form-label">Utilisateur *</label>
                                                            <select name="utilisateur_id" id="utilisateur_id"
                                                                class="form-control select2 @error('utilisateur_id') is-invalid @enderror" 
                                                                required>
                                                                <option value="">Sélectionnez un utilisateur</option>
                                                                @foreach ($utilisateurs as $utilisateur)
                                                                    <option value="{{ $utilisateur->id }}"
                                                                        {{ old('utilisateur_id', isset($categorie) ? $categorie->utilisateur_id : '') == $utilisateur->id ? 'selected' : '' }}
                                                                        data-email="{{ $utilisateur->email }}"
                                                                        data-telephone="{{ $utilisateur->telephone ?? 'Non défini' }}"
                                                                        data-boutique="{{ $utilisateur->nom_boutique ?? 'Non définie' }}">
                                                                        {{ $utilisateur->nom }}
                                                                        {{ $utilisateur->prenom ?? '' }} -
                                                                        {{ $utilisateur->email }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="form-text">
                                                                Sélectionnez l'utilisateur propriétaire de cette catégorie
                                                            </div>
                                                            @error('utilisateur_id')
                                                                <div class="error">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nom_categorie" class="form-label">Nom de la Catégorie *</label>
                                                            <input type="text" 
                                                                placeholder="Nom de la catégorie..."
                                                                name="nom_categorie"
                                                                value="{{ old('nom_categorie', isset($categorie) ? $categorie->nom_categorie : '') }}"
                                                                class="form-control @error('nom_categorie') is-invalid @enderror" 
                                                                id="nom_categorie"
                                                                aria-describedby="nom_categorieHelp" 
                                                                required />
                                                            <div class="form-text">
                                                                Nom unique et descriptif pour la catégorie
                                                            </div>
                                                            @error('nom_categorie')
                                                                <div class="error">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description</label>
                                                            <textarea placeholder="Description..." 
                                                                name="description" 
                                                                class="form-control @error('description') is-invalid @enderror" 
                                                                id="description"
                                                                aria-describedby="descriptionHelp" 
                                                                rows="3">{{ old('description', isset($categorie) ? $categorie->description : '') }}</textarea>
                                                            <div class="form-text">
                                                                Description détaillée de la catégorie
                                                            </div>
                                                            @error('description')
                                                                <div class="error">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>

                                                        <div class="d-flex gap-2 mt-4">
                                                            <a href="{{ route('admin.system.dashboard') }}"
                                                                class="btn btn-danger">
                                                                <i class="fas fa-times mr-1"></i>Annuler
                                                            </a>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fa-solid fa-{{ isset($categorie) ? 'save' : 'plus' }} mr-1"></i>
                                                                {{ isset($categorie) ? 'Modifier' : 'Créer' }}
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>

                                                <!-- Colonne d'informations -->
                                                <div class="col-md-4">
                                                    <!-- Informations de l'utilisateur sélectionné -->
                                                    <div class="info-card">
                                                        <h6 class="mb-3"><i class="fas fa-user mr-2"></i>Informations Utilisateur</h6>
                                                        <div id="user-info-display">
                                                            <div class="text-muted small">
                                                                Sélectionnez un utilisateur pour voir ses détails
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="info-card">
                                                        <h6 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Informations</h6>
                                                        <div class="small text-muted mb-3">
                                                            <strong>Création :</strong>
                                                            @if (isset($categorie) && $categorie->created_at)
                                                                {{ $categorie->created_at->format('d/m/Y H:i') }}
                                                            @else
                                                                À la création
                                                            @endif
                                                        </div>
                                                        <div class="small text-muted mb-3">
                                                            <strong>Dernière modification :</strong>
                                                            @if (isset($categorie) && $categorie->updated_at)
                                                                {{ $categorie->updated_at->format('d/m/Y H:i') }}
                                                            @else
                                                                À la création
                                                            @endif
                                                        </div>
                                                        <div class="small text-muted">
                                                            <strong>Statut :</strong>
                                                            <span class="badge badge-success">Active</span>
                                                        </div>
                                                    </div>

                                                    <div class="info-card">
                                                        <h6 class="mb-3"><i class="fas fa-lightbulb mr-2"></i>Conseils</h6>
                                                        <ul class="small pl-3 mb-0">
                                                            <li>Utilisez des noms courts et descriptifs</li>
                                                            <li>La description doit être claire et concise</li>
                                                            <li>Vérifiez l'unicité du nom</li>
                                                            <li>Documentez les cas d'utilisation</li>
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
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Initialisation de Select2
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Sélectionnez un utilisateur",
                allowClear: true,
                width: '100%'
            });

            // Affichage des informations de l'utilisateur sélectionné
            $('#utilisateur_id').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const userId = selectedOption.val();
                const userInfoDisplay = $('#user-info-display');

                if (userId) {
                    const userName = selectedOption.text().split(' - ')[0];
                    const userEmail = selectedOption.data('email');
                    const userTelephone = selectedOption.data('telephone');
                    const userBoutique = selectedOption.data('boutique');

                    // Générer les initiales pour l'avatar
                    const initiales = userName.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);

                    userInfoDisplay.html(`
                        <div class="user-info">
                            <div class="user-avatar">${initiales}</div>
                            <div>
                                <strong>${userName}</strong>
                                <div class="small text-muted">${userEmail}</div>
                            </div>
                        </div>
                        <div class="small mt-2">
                            <div><strong>Téléphone:</strong> ${userTelephone}</div>
                            <div><strong>Boutique:</strong> ${userBoutique}</div>
                        </div>
                    `);
                } else {
                    userInfoDisplay.html(
                        '<div class="text-muted small">Sélectionnez un utilisateur pour voir ses détails</div>'
                    );
                }
            });

            // Déclencher l'événement change au chargement si un utilisateur est déjà sélectionné
            @if (old('utilisateur_id', isset($categorie) ? $categorie->utilisateur_id : null))
                $('#utilisateur_id').trigger('change');
            @endif
        });
    </script>
@endpush