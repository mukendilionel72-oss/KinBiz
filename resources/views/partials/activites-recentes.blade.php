@forelse($activitesRecentes as $activite)
<div class="activity-item d-flex align-items-start mb-3 pb-3 border-bottom">
    <div class="activity-icon mr-3 mt-1">
        <i class="fas fa-{{ $activite['icone'] }} text-{{ $activite['couleur'] }} fa-lg"></i>
    </div>
    <div class="activity-content flex-grow-1">
        <h6 class="mb-1 font-weight-bold">{{ $activite['titre'] }}</h6>
        <p class="mb-1 text-muted">{{ $activite['description'] }}</p>
        <small class="text-muted"><i class="far fa-clock mr-1"></i>{{ $activite['heure'] }}</small>
    </div>
</div>
@empty
<div class="empty-state py-4">
    <i class="fas fa-history fa-2x mb-3"></i>
    <h5>Aucune activité récente</h5>
    <p>Les activités récentes apparaîtront ici</p>
</div>
@endforelse