@php
    $stockEpuise = $stockEpuise ?? 0;
    $stockFaible = $stockFaible ?? 0;
    $commandesAttente = $commandesAttente ?? 0;
    $creditsEnRetard = $creditsEnRetard ?? 0;
    $suggestionsCommandes = $suggestionsCommandes ?? 0;
    $inventairesEnCours = $inventairesEnCours ?? 0;
    $paiementsRetard = $paiementsRetard ?? 0;
@endphp

@if($stockEpuise > 0)
<div class="alert-item alert-stock-epuise mb-3 p-3">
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

@if($stockFaible > 0)
<div class="alert-item alert-stock-faible mb-3 p-3">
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

@if($commandesAttente > 0)
<div class="alert-item alert-commandes mb-3 p-3">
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

@if($creditsEnRetard > 0)
<div class="alert-item alert-credits mb-3 p-3">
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

@if($suggestionsCommandes > 0)
<div class="alert-item alert-inventaire mb-3 p-3">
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

@if($inventairesEnCours > 0)
<div class="alert-item alert-inventaire mb-3 p-3">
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

@if($paiementsRetard > 0)
<div class="alert-item alert-paiements mb-3 p-3">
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

@if($stockEpuise == 0 && $stockFaible == 0 && $commandesAttente == 0 && $creditsEnRetard == 0 && $suggestionsCommandes == 0 && $inventairesEnCours == 0 && $paiementsRetard == 0)
<div class="empty-state py-4">
    <i class="fas fa-check-circle text-success fa-2x mb-3"></i>
    <h5 class="text-success">Aucune alerte</h5>
    <p>Toutes les opérations sont à jour</p>
</div>
@endif

<style>
.alert-item {
    border-left: 4px solid;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.alert-item:hover {
    transform: translateX(5px);
}

.alert-stock-epuise {
    border-left-color: #e74c3c;
    background: rgba(231, 76, 60, 0.05);
}

.alert-stock-faible {
    border-left-color: #f39c12;
    background: rgba(243, 156, 18, 0.05);
}

.alert-commandes {
    border-left-color: #3498db;
    background: rgba(52, 152, 219, 0.05);
}

.alert-credits {
    border-left-color: #f1c40f;
    background: rgba(241, 196, 15, 0.05);
}

.alert-inventaire {
    border-left-color: #9b59b6;
    background: rgba(155, 89, 182, 0.05);
}

.alert-paiements {
    border-left-color: #e67e22;
    background: rgba(230, 126, 34, 0.05);
}

.badge-purple {
    background-color: #9b59b6;
    color: white;
}

.badge-orange {
    background-color: #e67e22;
    color: white;
}
</style>