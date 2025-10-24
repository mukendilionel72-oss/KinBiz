<!-- [ navigation menu ] start -->
<nav class="pcoded-navbar menupos-fixed menu-light brand-blue">
    <div class="navbar-wrapper">
        <div class="navbar-brand header-logo">
            <a href="#" class="b-brand">
                <img src="../assets/images/logo-kinbiz.svg" alt="KinBiz" class="logo images">
                <img src="../assets/images/logo-icon.svg" alt="" class="logo-thumb images">
            </a>
            <a class="mobile-menu" id="mobile-collapse"><span></span></a>
        </div>
        <div class="navbar-content scroll-div" style="height: calc(100vh - 120px); overflow-y: auto; overflow-x: hidden;">
            <ul class="nav pcoded-inner-navbar">
                <!-- Tableau de Bord -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Navigation Principale</label>
                </li>
                <li class="nav-item active">
                    <a href="{{ route('user.dashboard') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-house-door"></i></span>
                        <span class="pcoded-mtext">Tableau de Bord</span>
                    </a>
                </li>

                <!-- Ventes & Caisse -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Ventes & Caisse</label>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-cart"></i></span>
                        <span class="pcoded-mtext">Point de Vente</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-credit-card"></i></span>
                        <span class="pcoded-mtext">Transactions</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-people"></i></span>
                        <span class="pcoded-mtext">Clients</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-receipt"></i></span>
                        <span class="pcoded-mtext">Factures Ventes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-clock"></i></span>
                        <span class="pcoded-mtext">Ventes Crédit</span>
                    </a>
                </li>

                <!-- Gestion des Stocks -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Gestion des Stocks</label>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-box"></i></span>
                        <span class="pcoded-mtext">Produits</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-tags"></i></span>
                        <span class="pcoded-mtext">Catégories</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-truck"></i></span>
                        <span class="pcoded-mtext">Fournisseurs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-clipboard-data"></i></span>
                        <span class="pcoded-mtext">Inventaire</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-arrow-left-right"></i></span>
                        <span class="pcoded-mtext">Mouvements Stock</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-exclamation-triangle"></i></span>
                        <span class="pcoded-mtext">Alertes Stock</span>
                    </a>
                </li>

                <!-- Achats & Approvisionnement -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Achats & Approvisionnement</label>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-bag"></i></span>
                        <span class="pcoded-mtext">Achats</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-file-text"></i></span>
                        <span class="pcoded-mtext">Commandes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-arrow-repeat"></i></span>
                        <span class="pcoded-mtext">Commandes Auto</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-truck"></i></span>
                        <span class="pcoded-mtext">Réceptions</span>
                    </a>
                </li>

                <!-- Finances & Rapports -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Finances & Rapports</label>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-bar-chart"></i></span>
                        <span class="pcoded-mtext">Rapports de Ventes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-currency-dollar"></i></span>
                        <span class="pcoded-mtext">Finances</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-graph-down"></i></span>
                        <span class="pcoded-mtext">Dépenses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-credit-card"></i></span>
                        <span class="pcoded-mtext">Paiements</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-arrow-repeat"></i></span>
                        <span class="pcoded-mtext">Crédits Clients</span>
                    </a>
                </li>

                <!-- Tableau de Bord Admin -->
                <li class="nav-item">
                    <a href="{{ route('admin.system.dashboard') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-speedometer2"></i></span>
                        <span class="pcoded-mtext">Console Admin</span>
                    </a>
                </li>

                <!-- Automatisation -->
                <li class="nav-item pcoded-hasmenu">
                    <a href="#!" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-cpu"></i></span>
                        <span class="pcoded-mtext">Automatisation</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li><a href="#">Commandes Auto</a></li>
                        <li><a href="#">Alertes Stock</a></li>
                        <li><a href="#">Inventaire Auto</a></li>
                        <li><a href="#">Rapports Auto</a></li>
                    </ul>
                </li>

                <!-- Rapports & Analytics -->
                <li class="nav-item pcoded-hasmenu">
                    <a href="#!" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-graph-up"></i></span>
                        <span class="pcoded-mtext">Analytics</span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li><a href="#">Performance Ventes</a></li>
                        <li><a href="#">Analyse Stocks</a></li>
                        <li><a href="#">Rapports Financiers</a></li>
                        <li><a href="#">Tableaux de Bord</a></li>
                    </ul>
                </li>

                <!-- Support & Aide -->
                <li class="nav-item pcoded-menu-caption">
                    <label>Support</label>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-question-circle"></i></span>
                        <span class="pcoded-mtext">Aide & Support</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-bell"></i></span>
                        <span class="pcoded-mtext">Notifications</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="pcoded-micon"><i class="bi bi-book"></i></span>
                        <span class="pcoded-mtext">Documentation</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- [ navigation menu ] end -->

<style>
    .navbar-content.scroll-div {
        height: calc(100vh - 120px) !important;
        max-height: calc(100vh - 120px) !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }
    
    .navbar-content.scroll-div::-webkit-scrollbar {
        width: 6px;
    }
    
    .navbar-content.scroll-div::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .navbar-content.scroll-div::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    .navbar-content.scroll-div::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Cacher toute carte ou élément supplémentaire en bas */
    .navbar-content .card:last-child,
    .navbar-content > .card,
    .navbar-content > div:not(.scroll-div) {
        display: none !important;
    }

    /* Style pour les éléments de navigation */
    .pcoded-inner-navbar .nav-item {
        margin-bottom: 2px;
    }
    
    .pcoded-inner-navbar .nav-link {
        padding: 10px 15px;
        margin: 1px 8px;
        border-radius: 6px;
    }
    
    .pcoded-menu-caption {
        padding: 8px 20px;
        margin-top: 5px;
    }
    
    .pcoded-menu-caption label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>