<!-- [ Header ] start -->
<header class="navbar pcoded-header navbar-expand-lg navbar-light headerpos-fixed pt-3">
    <div class="m-header ">
        <a class="mobile-menu" id="mobile-collapse1" href="#!"><span></span></a>
        <a href="{{ route('admin.system.dashboard') }}" class="b-brand">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="" class="logo images">
            <img src="{{ asset('assets/images/logo-icon.svg') }}" alt="" class="logo-thumb images">
        </a>
    </div>
    <a class="mobile-menu" id="mobile-header" href="#!">
        <i class="fas fa-ellipsis-h"></i>
    </a>
    <div class="collapse navbar-collapse">
        <a href="#!" class="mob-toggler"></a>
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <div class="welcome-message">
                    <h5 class="mb-0">
                        <i class="fas fa-home mr-2"></i>
                        @auth
                            Bienvenue {{ Auth::user()->nom ?? Auth::user()->name }}
                        @else
                            Bienvenue sur votre tableau de bord
                        @endauth
                    </h5>
                    <p class="mb-0 text-muted">
                        <i class="fas fa-user-tag mr-2"></i>
                        @auth
                            @php
                                $userRoles = Auth::user()->roles ?? collect();
                                $roleNames = 'Utilisateur';
                                
                                if ($userRoles instanceof \Illuminate\Database\Eloquent\Collection && $userRoles->isNotEmpty()) {
                                    $roleNames = $userRoles->pluck('nom_role')->join(', ');
                                } elseif (is_array($userRoles) && !empty($userRoles)) {
                                    $roleNames = implode(', ', array_column($userRoles, 'nom_role'));
                                }
                            @endphp
                            Rôle: {{ $roleNames }}
                        @else
                            Gérez vos activités en toute simplicité
                        @endauth
                    </p>
                </div>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li>
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" data-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge badge-danger notification-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right notification">
                        <div class="noti-head">
                            <h6 class="d-inline-block m-b-0"><i class="fas fa-bell mr-2"></i>Notifications</h6>
                            <div class="float-right">
                                <a href="#!" class="m-r-10"><i class="fas fa-check-double mr-1"></i>Marquer comme lu</a>
                                <a href="#!"><i class="fas fa-trash-alt mr-1"></i>Tout effacer</a>
                            </div>
                        </div>
                        <ul class="noti-body">
                            <li class="n-title">
                                <p class="m-b-0"><i class="fas fa-star mr-2"></i>NOUVEAU</p>
                            </li>
                            <li class="notification">
                                <div class="media">
                                    <img class="img-radius" src="{{ asset('assets/images/user/avatar-1.jpg') }}" alt="Image de profil">
                                    <div class="media-body">
                                        <p><strong><i class="fas fa-user mr-1"></i>Jean Dupont</strong><span class="n-time text-muted"><i class="fas fa-clock m-r-10"></i>5 min</span></p>
                                        <p><i class="fas fa-ticket-alt mr-1"></i>Nouveau ticket ajouté</p>
                                    </div>
                                </div>
                            </li>
                            <li class="notification">
                                <div class="media">
                                    <img class="img-radius" src="{{ asset('assets/images/user/avatar-2.jpg') }}" alt="Image de profil">
                                    <div class="media-body">
                                        <p><strong><i class="fas fa-user mr-1"></i>Marie Martin</strong><span class="n-time text-muted"><i class="fas fa-clock m-r-10"></i>10 min</span></p>
                                        <p><i class="fas fa-envelope mr-1"></i>Nouveau message reçu</p>
                                    </div>
                                </div>
                            </li>
                            <li class="n-title">
                                <p class="m-b-0"><i class="fas fa-history mr-2"></i>PLUS TÔT</p>
                            </li>
                            <li class="notification">
                                <div class="media">
                                    <img class="img-radius" src="{{ asset('assets/images/user/avatar-3.jpg') }}" alt="Image de profil">
                                    <div class="media-body">
                                        <p><strong><i class="fas fa-user mr-1"></i>Pierre Lambert</strong><span class="n-time text-muted"><i class="fas fa-clock m-r-10"></i>30 min</span></p>
                                        <p><i class="fas fa-shopping-cart mr-1"></i>Commande traitée</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="noti-footer">
                            <a href="#!"><i class="fas fa-list mr-1"></i>Voir tout</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="dropdown drp-user">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <!-- Photo de profil AVEC STORAGE -->
                        @auth
                            @php
                                $userImage = Auth::user()->imageUrl;
                                $imageSrc = null;
                                
                                if ($userImage) {
                                    // Si c'est une URL complète
                                    if (filter_var($userImage, FILTER_VALIDATE_URL)) {
                                        $imageSrc = $userImage;
                                    } 
                                    // Si c'est un chemin dans storage
                                    else if (Storage::disk('public')->exists($userImage)) {
                                        $imageSrc = Storage::url($userImage);
                                    }
                                    // Si c'est un chemin relatif simple
                                    else if (file_exists(public_path($userImage))) {
                                        $imageSrc = asset($userImage);
                                    }
                                }
                            @endphp
                            
                            @if($imageSrc)
                                <img src="{{ $imageSrc }}" class="img-radius" alt="Photo profil" style="width: 35px; height: 35px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="avatar-placeholder" style="width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: none; align-items: center; justify-content: center;">
                                    <i class="fas fa-user text-white" style="font-size: 1rem;"></i>
                                </div>
                            @else
                                <div class="avatar-placeholder" style="width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user text-white" style="font-size: 1rem;"></i>
                                </div>
                            @endif
                        @else
                            <div class="avatar-placeholder" style="width: 35px; height: 35px; border-radius: 50%; background: #6c757d; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user text-white" style="font-size: 1rem;"></i>
                            </div>
                        @endauth
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-notification">
                        <div class="pro-head">
                            <!-- Photo profil AVEC STORAGE -->
                            @auth
                                @php
                                    $userImage = Auth::user()->imageUrl;
                                    $imageSrc = null;
                                    
                                    if ($userImage) {
                                        if (filter_var($userImage, FILTER_VALIDATE_URL)) {
                                            $imageSrc = $userImage;
                                        } 
                                        else if (Storage::disk('public')->exists($userImage)) {
                                            $imageSrc = Storage::url($userImage);
                                        }
                                        else if (file_exists(public_path($userImage))) {
                                            $imageSrc = asset($userImage);
                                        }
                                    }
                                @endphp
                                
                                @if($imageSrc)
                                    <img src="{{ $imageSrc }}" class="img-radius" alt="Photo de profil" style="width: 40px; height: 40px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="avatar-placeholder" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: none; align-items: center; justify-content: center;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                @else
                                    <div class="avatar-placeholder" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                @endif
                                <span>
                                    <i class="fas fa-user-circle mr-2"></i>
                                    {{ Auth::user()->nom ?? Auth::user()->name }}
                                </span>
                            @else
                                <div class="avatar-placeholder" style="width: 40px; height: 40px; border-radius: 50%; background: #6c757d; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <span><i class="fas fa-user-circle mr-2"></i>Invité</span>
                            @endauth
                            
                            <a href="{{ route('logout') }}" class="dud-logout" title="Déconnexion" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                        <ul class="pro-body">
                            <!-- Info rôle dynamique -->
                            @auth
                                <li class="px-3 py-2 text-muted small border-bottom">
                                    <i class="fas fa-user-tag mr-2"></i>
                                    @php
                                        $userRoles = Auth::user()->roles ?? collect();
                                        $mainRole = 'Utilisateur';
                                        $rolesCount = 0;
                                        
                                        if ($userRoles instanceof \Illuminate\Database\Eloquent\Collection) {
                                            $mainRole = $userRoles->first()->nom_role ?? 'Utilisateur';
                                            $rolesCount = $userRoles->count();
                                        } elseif (is_array($userRoles) && !empty($userRoles)) {
                                            $mainRole = $userRoles[0]['nom_role'] ?? 'Utilisateur';
                                            $rolesCount = count($userRoles);
                                        }
                                    @endphp
                                    {{ $mainRole }}
                                    @if($rolesCount > 1)
                                        <span class="badge badge-light ml-1">+{{ $rolesCount - 1 }}</span>
                                    @endif
                                </li>
                            @endauth
                            
                            <li><a href="{{route('user.profile')}}" class="dropdown-item"><i class="fas fa-user mr-2"></i>Profil</a></li>
                            
                            <!-- 🔥 CORRECTION : Masquer Paramètres si pas admin -->
                            @auth
                                @if(Auth::user()->isAdmin())
                                    <li><a href="#" class="dropdown-item"><i class="fas fa-cog mr-2"></i>Paramètres</a></li>
                                @else
                                    <li><a href="#" class="dropdown-item text-muted" onclick="event.preventDefault(); alert('Accès réservé aux administrateurs');"><i class="fas fa-cog mr-2"></i>Paramètres <small class="text-danger">(Admin uniquement)</small></a></li>
                                @endif
                            @endauth
                            
                            <li><a href="#" class="dropdown-item"><i class="fas fa-envelope mr-2"></i>Mes messages</a></li>
                            <li><a href="#" class="dropdown-item"><i class="fas fa-lock mr-2"></i>Verrouiller l'écran</a></li>
                        </ul>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</header>
<!-- [ Header ] end -->