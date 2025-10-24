@forelse($topProduits as $produit)
<tr>
    <td>
        <div class="d-flex align-items-center">
            @if($produit->imageUrls)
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
        {{ number_format($produit->ca_generé, 0, ',', ' ') }} {{ $produit->devise ?? $devise ?? 'USD' }}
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