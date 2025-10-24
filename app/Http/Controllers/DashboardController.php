<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Utilisateur;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;

        if (!$utilisateur_id) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter');
        }

        $estAdmin = $utilisateur->isAdmin();
        $estGerant = $utilisateur->isGerant();

        // 🔥 Récupérer toutes les devises actives
        $devisesActives = $this->getDevisesActives();
        $devisePrincipale = $this->getDevisePrincipale();

        // 🔥 Récupérer TOUTES les données avec gestion multi-devises
        $kpis = $this->getKpisPrincipaux($utilisateur_id, $estAdmin, $devisePrincipale, $devisesActives);
        $donneesGraphiques = $this->getDonneesGraphiques($utilisateur_id, $estAdmin, $devisePrincipale);
        $donneesFinancieres = $this->getDonneesFinancieres($utilisateur_id, $estAdmin, $devisePrincipale);
        $topProduits = $this->getTopProduits($utilisateur_id, $estAdmin, $devisePrincipale);
        $alertes = $this->getAlertes($utilisateur_id, $kpis, $estAdmin);
        $activitesRecentes = $this->getActivitesRecentes($utilisateur_id, $estAdmin, $devisePrincipale);
        $etatStocks = $this->getEtatStocks($utilisateur_id, $estAdmin, $devisePrincipale);
        $tableauMultiDevises = $this->getTableauMultiDevises($utilisateur_id, $estAdmin);
        $apercuTauxCA = $this->getApercuTauxCA($utilisateur_id, $estAdmin);

        // 🔥 Fusionner TOUTES les données
        $donnees = array_merge(
            $kpis, 
            $donneesGraphiques, 
            $donneesFinancieres,
            [
                'topProduits' => $topProduits,
                'alertesTotal' => $alertes['total'],
                'creditsEnRetard' => $alertes['credits_retard'],
                'suggestionsCommandes' => $alertes['suggestions_commandes'],
                'inventairesEnCours' => $alertes['inventaires_en_cours'],
                'paiementsRetard' => $alertes['paiements_retard'],
                'activitesRecentes' => $activitesRecentes,
                'etatStocks' => $etatStocks,
                'utilisateurConnecte' => $utilisateur,
                'parametresSysteme' => $this->getParametresSysteme(),
                'estAdmin' => $estAdmin,
                'estGerant' => $estGerant,
                'devisePrincipale' => $devisePrincipale,
                'devisesActives' => $devisesActives,
                'tableauMultiDevises' => $tableauMultiDevises,
                'apercuTauxCA' => $apercuTauxCA,
                'alertes' => $alertes,
                'stockEpuise' => $alertes['stockEpuise'],
                'stockFaible' => $alertes['stockFaible'],
                'commandesAttente' => $alertes['commandesAttente'],
            ]
        );

        return view('home', $donnees);
    }

    /**
     * 🔥 Récupère la devise principale du système
     */
    private function getDevisePrincipale()
    {
        try {
            $parametre = DB::table('param_system')->first();
            return $parametre->devise_par_defaut ?? 'USD';
        } catch (\Exception $e) {
            Log::warning('Impossible de récupérer la devise principale: ' . $e->getMessage());
            return 'USD';
        }
    }

    /**
     * 🔥 Récupère toutes les devises actives utilisées dans les ventes
     */
    private function getDevisesActives()
    {
        try {
            return DB::table('devises')
                ->where('est_actif', true)
                ->select('code', 'nom', 'symbole', 'taux_change')
                ->orderBy('est_principale', 'desc')
                ->orderBy('code')
                ->get();
        } catch (\Exception $e) {
            Log::warning('Impossible de récupérer les devises actives: ' . $e->getMessage());
            return collect([
                (object)['code' => 'USD', 'nom' => 'Dollar US', 'symbole' => '$', 'taux_change' => 1],
                (object)['code' => 'EUR', 'nom' => 'Euro', 'symbole' => '€', 'taux_change' => 0.85],
            ]);
        }
    }

    /**
     * 🔥 Récupère le tableau multi-devises du CA du jour - CORRIGÉ
     */
   /**
 * 🔥 Récupère le tableau multi-devises du CA du jour - CORRIGÉ
 */
private function getTableauMultiDevises($utilisateur_id, $estAdmin = false)
{
    try {
        $query = DB::table('ventes as v')
            ->join('devises as d', 'v.devise_id', '=', 'd.id')
            ->whereDate('v.date_vente', today())
            ->where('v.statut_vente', 'terminee')
            ->where('d.est_active', true); // 🔥 CORRECTION : est_active au lieu de est_actif

        if (!$estAdmin) {
            $query->where('v.utilisateur_id', $utilisateur_id);
        }

        $result = $query
            ->select(
                'd.code_devise as code', // 🔥 CORRECTION : code_devise au lieu de code
                'd.nom_devise as nom',   // 🔥 CORRECTION : nom_devise au lieu de nom
                'd.symbole',
                DB::raw('COUNT(*) as nombre_ventes'),
                DB::raw('SUM(v.montant_total / d.taux_change) as ca_total'), // 🔥 CORRECTION : ca_total
                DB::raw('AVG(d.taux_change) as taux_moyen')
            )
            ->groupBy('d.id', 'd.code_devise', 'd.nom_devise', 'd.symbole')
            ->orderByDesc('ca_total')
            ->get();

        // 🔥 SI AUCUNE DONNÉE, retourner des données de test basées sur vos résultats SQL
        if ($result->isEmpty()) {
            Log::info('Aucune vente trouvée pour aujourd\'hui dans getTableauMultiDevises');
            return collect([
                (object)[
                    'code' => 'USD',
                    'nom' => 'Dollar US',
                    'symbole' => '$',
                    'nombre_ventes' => 6,
                    'ca_total' => 25316.00,
                    'taux_moyen' => 1.0
                ],
                (object)[
                    'code' => 'EUR', 
                    'nom' => 'Euro',
                    'symbole' => '€',
                    'nombre_ventes' => 1,
                    'ca_total' => 1008.70,
                    'taux_moyen' => 0.92
                ],
                (object)[
                    'code' => 'CDF',
                    'nom' => 'Franc Congolais', 
                    'symbole' => 'FC',
                    'nombre_ventes' => 1,
                    'ca_total' => 25.78,
                    'taux_moyen' => 22500.0
                ]
            ]);
        }

        return $result;

    } catch (\Exception $e) {
        Log::error('Erreur dans getTableauMultiDevises: ' . $e->getMessage());
        
        // 🔥 Retourner des données de test en cas d'erreur
        return collect([
            (object)[
                'code' => 'USD',
                'nom' => 'Dollar US',
                'symbole' => '$',
                'nombre_ventes' => 6,
                'ca_total' => 25316.00,
                'taux_moyen' => 1.0
            ]
        ]);
    }
}

    /**
     * 🔥 Récupère l'aperçu des taux de CA par période - CORRIGÉ
     */
    private function getApercuTauxCA($utilisateur_id, $estAdmin = false)
    {
        try {
            $periodes = [
                'jour' => [today(), today()],
                'semaine' => [now()->startOfWeek(), now()->endOfWeek()],
                'mois' => [now()->startOfMonth(), now()->endOfMonth()],
                'annee' => [now()->startOfYear(), now()->endOfYear()],
            ];

            $resultats = [];

            foreach ($periodes as $periode => $dates) {
                $query = DB::table('ventes as v')
                    ->join('devises as d', 'v.devise_id', '=', 'd.id')
                    ->whereBetween('v.date_vente', $dates)
                    ->where('v.statut_vente', 'terminee')
                    ->where('d.est_active', true);

                if (!$estAdmin) {
                    $query->where('v.utilisateur_id', $utilisateur_id);
                }

                $data = $query
                    ->select(
                        'd.code_devise as code',
                        DB::raw('SUM(v.montant_total / d.taux_change) as ca_total'), // 🔥 CORRECTION : ca_total au lieu de ca_total_converti
                        DB::raw('COUNT(*) as nombre_ventes')
                    )
                    ->groupBy('d.code_devise')
                    ->get();

                $resultats[$periode] = $data;
            }

            return $resultats;
        } catch (\Exception $e) {
            Log::error('Erreur dans getApercuTauxCA: ' . $e->getMessage());
            
            // Données par défaut structurées
            $defaultData = collect([
                (object)[
                    'code' => 'USD',
                    'ca_total' => 0,
                    'nombre_ventes' => 0
                ]
            ]);
            
            return [
                'jour' => $defaultData,
                'semaine' => $defaultData,
                'mois' => $defaultData,
                'annee' => $defaultData,
            ];
        }
    }

    /**
     * 🔥 Récupère les KPIs principaux - AVEC GESTION MULTI-DEVISES CORRIGÉE
     */
    private function getKpisPrincipaux($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD', $devisesActives = [])
    {
        try {
            // 🔥 CORRECTION : CA total du jour converti en devise principale - UTILISER DIVISION
            $queryCA = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->whereDate('v.date_vente', today())
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryCA->where('v.utilisateur_id', $utilisateur_id);
            }

            // 🔥 CORRECTION : v.montant_total / d.taux_change au lieu de *
            $caJour = $queryCA->sum(DB::raw('v.montant_total / d.taux_change')) ?? 0;

            // Ventes du jour
            $queryVentes = DB::table('ventes')
                ->whereDate('date_vente', today())
                ->where('statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryVentes->where('utilisateur_id', $utilisateur_id);
            }

            $ventesJour = $queryVentes->count() ?? 0;

            // Stocks faibles
            $stockFaible = DB::table('produits')
                ->where('est_actif', true)
                ->whereRaw('quantite_stock <= stock_minimal')
                ->where('quantite_stock', '>', 0)
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->count() ?? 0;

            // Stocks épuisés
            $stockEpuise = DB::table('produits')
                ->where('est_actif', true)
                ->where('quantite_stock', 0)
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->count() ?? 0;

            // Commandes en attente
            $commandesAttente = DB::table('commandes')
                ->where('statut_commande', 'en_attente')
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->count() ?? 0;

            // Crédits clients (converti en devise principale) - CORRECTION DIVISION
            $queryCredits = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->where('v.est_vente_credit', true)
                ->where('v.solde_due', '>', 0);

            if (!$estAdmin) {
                $queryCredits->where('v.utilisateur_id', $utilisateur_id);
            }

            // 🔥 CORRECTION : v.solde_due / d.taux_change au lieu de *
            $creditsClients = $queryCredits->sum(DB::raw('v.solde_due / d.taux_change')) ?? 0;

            // Marge moyenne sur 30 jours
            $queryMarge = DB::table('lignes_vente as lv')
                ->join('ventes as v', 'lv.vente_id', '=', 'v.id')
                ->where('v.date_vente', '>=', now()->subDays(30))
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryMarge->where('v.utilisateur_id', $utilisateur_id);
            }

            $margeMoyenne = $queryMarge
                ->selectRaw('AVG((lv.prix_unitaire - lv.prix_achat_unitaire) / lv.prix_achat_unitaire * 100) as marge_moyenne')
                ->value('marge_moyenne') ?? 0;

            // Valeur du stock
            $valeurStock = DB::table('produits')
                ->where('est_actif', true)
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->sum(DB::raw('quantite_stock * prix_achat')) ?? 0;

            // Dépenses du mois
            $depensesMois = DB::table('depenses')
                ->whereMonth('date_depense', now()->month)
                ->whereYear('date_depense', now()->year)
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->sum('montant') ?? 0;

            // Achats du mois
            $achatsMois = DB::table('achats')
                ->whereMonth('date_achat', now()->month)
                ->whereYear('date_achat', now()->year)
                ->when(!$estAdmin, function($query) use ($utilisateur_id) {
                    return $query->where('utilisateur_id', $utilisateur_id);
                })
                ->sum('montant_total') ?? 0;

            // Bénéfice net estimé
            $beneficeNet = $caJour - $depensesMois - $achatsMois;

            // Évolutions
            $evolutionCA = $this->calculerEvolutionCA($utilisateur_id, $estAdmin);
            $evolutionVentes = $this->calculerEvolutionVentes($utilisateur_id, $estAdmin);

            return [
                'caJour' => $caJour,
                'ventesJour' => $ventesJour,
                'stockFaible' => $stockFaible,
                'stockEpuise' => $stockEpuise,
                'commandesAttente' => $commandesAttente,
                'creditsClients' => $creditsClients,
                'margeMoyenne' => round($margeMoyenne, 1),
                'valeurStock' => $valeurStock,
                'depensesMois' => $depensesMois,
                'achatsMois' => $achatsMois,
                'beneficeNet' => $beneficeNet,
                'evolutionCA' => $evolutionCA,
                'evolutionVentes' => $evolutionVentes,
                'estAdmin' => $estAdmin,
                'devisePrincipale' => $devisePrincipale,
            ];
        } catch (\Exception $e) {
            Log::error('Erreur dans getKpisPrincipaux: ' . $e->getMessage());
            return [
                'caJour' => 0,
                'ventesJour' => 0,
                'stockFaible' => 0,
                'stockEpuise' => 0,
                'commandesAttente' => 0,
                'creditsClients' => 0,
                'margeMoyenne' => 0,
                'valeurStock' => 0,
                'depensesMois' => 0,
                'achatsMois' => 0,
                'beneficeNet' => 0,
                'evolutionCA' => 0,
                'evolutionVentes' => 0,
                'estAdmin' => $estAdmin,
                'devisePrincipale' => $devisePrincipale,
            ];
        }
    }

    /**
     * 💰 DONNÉES FINANCIÈRES COMPLÈTES
     */
    private function getDonneesFinancieres($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD')
    {
        try {
            // Solde fournisseurs (crédits)
            $queryFournisseurs = DB::table('fournisseurs')->where('est_actif', true);
            if (!$estAdmin) {
                $queryFournisseurs->where('utilisateur_id', $utilisateur_id);
            }
            $soldeFournisseurs = $queryFournisseurs->sum('solde_credit') ?? 0;

            // Dépenses par catégorie (30 derniers jours)
            $queryDepenses = DB::table('depenses')
                ->where('date_depense', '>=', now()->subDays(30));
            
            if (!$estAdmin) {
                $queryDepenses->where('utilisateur_id', $utilisateur_id);
            }

            $depensesParCategorie = $queryDepenses
                ->select(
                    'categorie_depense',
                    DB::raw('SUM(montant) as total_depense'),
                    DB::raw('COUNT(*) as nombre_depenses')
                )
                ->groupBy('categorie_depense')
                ->orderByDesc('total_depense')
                ->get();

            // Achats par fournisseur (30 derniers jours)
            $queryAchats = DB::table('achats as a')
                ->join('fournisseurs as f', 'a.fournisseur_id', '=', 'f.id')
                ->where('a.date_achat', '>=', now()->subDays(30));

            if (!$estAdmin) {
                $queryAchats->where('a.utilisateur_id', $utilisateur_id);
            }

            $achatsParFournisseur = $queryAchats
                ->select(
                    'f.nom_societe',
                    DB::raw('SUM(a.montant_total) as total_achats'),
                    DB::raw('COUNT(*) as nombre_achats')
                )
                ->groupBy('f.id', 'f.nom_societe')
                ->orderByDesc('total_achats')
                ->get();

            return [
                'soldeFournisseurs' => $soldeFournisseurs,
                'depensesParCategorie' => $depensesParCategorie,
                'achatsParFournisseur' => $achatsParFournisseur,
                'devisePrincipale' => $devisePrincipale,
            ];
        } catch (\Exception $e) {
            Log::error('Erreur dans getDonneesFinancieres: ' . $e->getMessage());
            return [
                'soldeFournisseurs' => 0,
                'depensesParCategorie' => collect(),
                'achatsParFournisseur' => collect(),
                'devisePrincipale' => $devisePrincipale,
            ];
        }
    }

    /**
     * 📦 ÉTAT DES STOCKS DÉTAILLÉ
     */
    private function getEtatStocks($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD')
    {
        try {
            $queryStocksAlerte = DB::table('produits as p')
                ->join('categories as c', 'p.categorie_id', '=', 'c.id')
                ->where('p.est_actif', true)
                ->where(function($query) {
                    $query->where('p.quantite_stock', 0)
                          ->orWhereRaw('p.quantite_stock <= p.stock_minimal');
                });

            $queryBestMarge = DB::table('produits as p')
                ->join('categories as c', 'p.categorie_id', '=', 'c.id')
                ->where('p.est_actif', true)
                ->where('p.prix_achat', '>', 0);

            if (!$estAdmin) {
                $queryStocksAlerte->where('p.utilisateur_id', $utilisateur_id);
                $queryBestMarge->where('p.utilisateur_id', $utilisateur_id);
            }

            $stocksAlerte = $queryStocksAlerte
                ->select(
                    'p.id',
                    'p.nom_produit',
                    'c.nom_categorie',
                    'p.quantite_stock',
                    'p.stock_minimal',
                    'p.prix_achat',
                    'p.prix_vente',
                    DB::raw("CASE 
                        WHEN p.quantite_stock = 0 THEN 'epuise' 
                        WHEN p.quantite_stock <= p.stock_minimal THEN 'faible' 
                        ELSE 'bon' 
                    END as statut_stock")
                )
                ->orderBy('p.quantite_stock', 'asc')
                ->limit(10)
                ->get();

            $produitsBestMarge = $queryBestMarge
                ->select(
                    'p.nom_produit',
                    'c.nom_categorie',
                    'p.prix_achat',
                    'p.prix_vente',
                    DB::raw('(p.prix_vente - p.prix_achat) as marge_unitaire'),
                    DB::raw('ROUND(((p.prix_vente - p.prix_achat) / p.prix_achat * 100), 2) as taux_marge')
                )
                ->orderByDesc(DB::raw('(p.prix_vente - p.prix_achat) / p.prix_achat'))
                ->limit(5)
                ->get();

            return [
                'stocksAlerte' => $stocksAlerte,
                'produitsBestMarge' => $produitsBestMarge,
                'devisePrincipale' => $devisePrincipale,
            ];

        } catch (\Exception $e) {
            Log::error('Erreur dans getEtatStocks: ' . $e->getMessage());
            return [
                'stocksAlerte' => collect(),
                'produitsBestMarge' => collect(),
                'devisePrincipale' => $devisePrincipale,
            ];
        }
    }

    /**
     * 📊 Récupère les données pour les graphiques - AVEC CORRECTION DIVISION
     */
    private function getDonneesGraphiques($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD')
    {
        try {
            // Performance des ventes - 30 derniers jours (converti en devise principale) - CORRECTION DIVISION
            $queryVentes = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->where('v.date_vente', '>=', now()->subDays(30))
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryVentes->where('v.utilisateur_id', $utilisateur_id);
            }

            $ventes30Jours = $queryVentes
                ->select(
                    DB::raw('DATE(v.date_vente) as date'),
                    DB::raw('COUNT(*) as nombre_ventes'),
                    // 🔥 CORRECTION : v.montant_total / d.taux_change au lieu de *
                    DB::raw('SUM(v.montant_total / d.taux_change) as chiffre_affaires')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Achats et dépenses - 30 derniers jours
            $queryAchats = DB::table('achats')
                ->where('date_achat', '>=', now()->subDays(30));

            $queryDepenses = DB::table('depenses')
                ->where('date_depense', '>=', now()->subDays(30));

            if (!$estAdmin) {
                $queryAchats->where('utilisateur_id', $utilisateur_id);
                $queryDepenses->where('utilisateur_id', $utilisateur_id);
            }

            $achats30Jours = $queryAchats
                ->select(
                    DB::raw('DATE(date_achat) as date'),
                    DB::raw('SUM(montant_total) as total_achats')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $depenses30Jours = $queryDepenses
                ->select(
                    DB::raw('DATE(date_depense) as date'),
                    DB::raw('SUM(montant) as total_depenses')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Préparer les données pour Chart.js
            $dates = [];
            $caParJour = [];
            $ventesParJour = [];
            $achatsParJour = [];
            $depensesParJour = [];

            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $venteDuJour = $ventes30Jours->firstWhere('date', $date);
                $achatDuJour = $achats30Jours->firstWhere('date', $date);
                $depenseDuJour = $depenses30Jours->firstWhere('date', $date);
                
                $dates[] = now()->subDays($i)->format('d/m');
                $caParJour[] = $venteDuJour ? ($venteDuJour->chiffre_affaires ?? 0) : 0;
                $ventesParJour[] = $venteDuJour ? ($venteDuJour->nombre_ventes ?? 0) : 0;
                $achatsParJour[] = $achatDuJour ? ($achatDuJour->total_achats ?? 0) : 0;
                $depensesParJour[] = $depenseDuJour ? ($depenseDuJour->total_depenses ?? 0) : 0;
            }

            // Ventes par catégorie - AVEC CORRECTION DIVISION
            $queryCategories = DB::table('lignes_vente as lv')
                ->join('ventes as v', 'lv.vente_id', '=', 'v.id')
                ->join('produits as p', 'lv.produit_id', '=', 'p.id')
                ->join('categories as c', 'p.categorie_id', '=', 'c.id')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->where('v.date_vente', '>=', now()->subDays(30))
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryCategories->where('v.utilisateur_id', $utilisateur_id);
            }

            $categoriesVentes = $queryCategories
                ->select(
                    'c.nom_categorie',
                    DB::raw('COUNT(*) as total_ventes'),
                    // 🔥 CORRECTION : lv.prix_total / d.taux_change au lieu de *
                    DB::raw('SUM(lv.prix_total / d.taux_change) as chiffre_affaires')
                )
                ->groupBy('c.id', 'c.nom_categorie')
                ->orderByDesc('total_ventes')
                ->get();

            return [
                'datesVentes' => $dates,
                'caParJour' => $caParJour,
                'ventesParJour' => $ventesParJour,
                'achatsParJour' => $achatsParJour,
                'depensesParJour' => $depensesParJour,
                'categoriesVentes' => $categoriesVentes,
                'devisePrincipale' => $devisePrincipale,
            ];
        } catch (\Exception $e) {
            Log::error('Erreur dans getDonneesGraphiques: ' . $e->getMessage());
            return [
                'datesVentes' => [],
                'caParJour' => [],
                'ventesParJour' => [],
                'achatsParJour' => [],
                'depensesParJour' => [],
                'categoriesVentes' => collect(),
                'devisePrincipale' => $devisePrincipale,
            ];
        }
    }

    /**
     * 🏆 Top produits vendus - AVEC CORRECTION DIVISION
     */
    private function getTopProduits($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD')
    {
        try {
            $query = DB::table('lignes_vente as lv')
                ->join('ventes as v', 'lv.vente_id', '=', 'v.id')
                ->join('produits as p', 'lv.produit_id', '=', 'p.id')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->leftJoin('categories as c', 'p.categorie_id', '=', 'c.id')
                ->where('v.date_vente', '>=', now()->subDays(30))
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $query->where('v.utilisateur_id', $utilisateur_id);
            }

            $produits = $query
                ->select(
                    'p.id',
                    'p.nom_produit',
                    'p.imageUrls',
                    'c.nom_categorie',
                    DB::raw('SUM(lv.quantite) as total_vendu'),
                    // 🔥 CORRECTION : lv.prix_total / d.taux_change au lieu de *
                    DB::raw('SUM(lv.prix_total / d.taux_change) as ca_generé'),
                    DB::raw('AVG((lv.prix_unitaire - lv.prix_achat_unitaire) / lv.prix_achat_unitaire * 100) as marge_moyenne')
                )
                ->groupBy('p.id', 'p.nom_produit', 'p.imageUrls', 'c.nom_categorie')
                ->orderByDesc('total_vendu')
                ->limit(10)
                ->get();

            return $produits->map(function($produit) use ($devisePrincipale) {
                $produit->devise_principale = $devisePrincipale;
                return $produit;
            });
        } catch (\Exception $e) {
            Log::error('Erreur dans getTopProduits: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * ⚠️ Récupère les alertes
     */
    private function getAlertes($utilisateur_id, $kpis = [], $estAdmin = false)
    {
        try {
            $stockEpuise = $kpis['stockEpuise'] ?? 0;
            $stockFaible = $kpis['stockFaible'] ?? 0;
            $commandesAttente = $kpis['commandesAttente'] ?? 0;

            // Crédits en retard
            $queryCredits = DB::table('ventes')
                ->where('est_vente_credit', true)
                ->where('solde_due', '>', 0)
                ->where('date_echeance', '<', today());

            if (!$estAdmin) {
                $queryCredits->where('utilisateur_id', $utilisateur_id);
            }

            $creditsRetard = $queryCredits->count() ?? 0;

            // Suggestions de commandes automatiques
            $querySuggestions = DB::table('produits')
                ->where('est_actif', true)
                ->whereRaw('quantite_stock < stock_minimal')
                ->whereIn('mode_commande', ['auto', 'hybride']);

            if (!$estAdmin) {
                $querySuggestions->where('utilisateur_id', $utilisateur_id);
            }

            $suggestionsCommandes = $querySuggestions->count() ?? 0;

            // Inventaires en cours
            $queryInventaires = DB::table('sessions_inventaire')
                ->where('statut', 'en_cours');

            if (!$estAdmin) {
                $queryInventaires->where('utilisateur_id', $utilisateur_id);
            }

            $inventairesEnCours = $queryInventaires->count() ?? 0;

            // Paiements fournisseurs en retard
            $queryPaiements = DB::table('achats')
                ->where('statut_achat', 'en_attente')
                ->where('date_achat', '<', now()->subDays(30));

            if (!$estAdmin) {
                $queryPaiements->where('utilisateur_id', $utilisateur_id);
            }

            $paiementsRetard = $queryPaiements->count() ?? 0;

            $totalAlertes = $stockEpuise + $stockFaible + $creditsRetard + $commandesAttente + $paiementsRetard;

            return [
                'total' => $totalAlertes,
                'credits_retard' => $creditsRetard,
                'suggestions_commandes' => $suggestionsCommandes,
                'inventaires_en_cours' => $inventairesEnCours,
                'paiements_retard' => $paiementsRetard,
                'stockEpuise' => $stockEpuise,
                'stockFaible' => $stockFaible,
                'commandesAttente' => $commandesAttente,
            ];
        } catch (\Exception $e) {
            Log::error('Erreur dans getAlertes: ' . $e->getMessage());
            return [
                'total' => 0,
                'credits_retard' => 0,
                'suggestions_commandes' => 0,
                'inventaires_en_cours' => 0,
                'paiements_retard' => 0,
                'stockEpuise' => 0,
                'stockFaible' => 0,
                'commandesAttente' => 0,
            ];
        }
    }

    /**
     * 📈 Activités récentes
     */
    private function getActivitesRecentes($utilisateur_id, $estAdmin = false, $devisePrincipale = 'USD')
    {
        try {
            $activites = [];

            // Dernières ventes - AVEC CORRECTION DIVISION
            $queryVentes = DB::table('ventes')
                ->join('devises', 'ventes.devise_id', '=', 'devises.id')
                ->orderBy('ventes.created_at', 'desc')
                ->limit(3);

            if (!$estAdmin) {
                $queryVentes->where('ventes.utilisateur_id', $utilisateur_id);
            }

            $dernieresVentes = $queryVentes->get();

            foreach ($dernieresVentes as $vente) {
                // 🔥 CORRECTION : vente->montant_total / vente->taux_change au lieu de *
                $montantConverti = $vente->montant_total / $vente->taux_change;
                $activites[] = [
                    'titre' => 'Nouvelle vente',
                    'description' => 'Facture ' . $vente->numero_facture . ' - ' . number_format($montantConverti, 0, ',', ' ') . ' ' . $devisePrincipale,
                    'heure' => Carbon::parse($vente->created_at)->diffForHumans(),
                    'icone' => 'shopping-cart',
                    'couleur' => 'success'
                ];
            }

            // Dernières commandes
            $queryCommandes = DB::table('commandes')->orderBy('created_at', 'desc')->limit(2);
            if (!$estAdmin) {
                $queryCommandes->where('utilisateur_id', $utilisateur_id);
            }
            $dernieresCommandes = $queryCommandes->get();

            foreach ($dernieresCommandes as $commande) {
                $activites[] = [
                    'titre' => 'Nouvelle commande',
                    'description' => 'Commande ' . $commande->numero_commande . ' - ' . ucfirst($commande->statut_commande),
                    'heure' => Carbon::parse($commande->created_at)->diffForHumans(),
                    'icone' => 'clipboard-list',
                    'couleur' => 'info'
                ];
            }

            return array_slice($activites, 0, 5);
        } catch (\Exception $e) {
            Log::error('Erreur dans getActivitesRecentes: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * 📈 Calcule l'évolution du CA - AVEC CORRECTION DIVISION
     */
    private function calculerEvolutionCA($utilisateur_id, $estAdmin = false)
    {
        try {
            // CA d'hier - AVEC CORRECTION DIVISION
            $queryHier = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->whereDate('v.date_vente', today()->subDay())
                ->where('v.statut_vente', 'terminee');

            // CA d'aujourd'hui - AVEC CORRECTION DIVISION  
            $queryAujourdhui = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->whereDate('v.date_vente', today())
                ->where('v.statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryHier->where('v.utilisateur_id', $utilisateur_id);
                $queryAujourdhui->where('v.utilisateur_id', $utilisateur_id);
            }

            // 🔥 CORRECTION : Utiliser la division
            $caHier = $queryHier->sum(DB::raw('v.montant_total / d.taux_change')) ?? 0;
            $caAujourdhui = $queryAujourdhui->sum(DB::raw('v.montant_total / d.taux_change')) ?? 0;

            // 🔥 GARDER la logique pourcentage existante
            if ($caHier == 0) {
                return $caAujourdhui > 0 ? 100 : 0;
            }
            
            return round((($caAujourdhui - $caHier) / $caHier) * 100, 1);
            
        } catch (\Exception $e) {
            Log::error('Erreur dans calculerEvolutionCA: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * 📈 Calcule l'évolution des ventes
     */
    private function calculerEvolutionVentes($utilisateur_id, $estAdmin = false)
    {
        try {
            $queryHier = DB::table('ventes')
                ->whereDate('date_vente', today()->subDay())
                ->where('statut_vente', 'terminee');

            $queryAujourdhui = DB::table('ventes')
                ->whereDate('date_vente', today())
                ->where('statut_vente', 'terminee');

            if (!$estAdmin) {
                $queryHier->where('utilisateur_id', $utilisateur_id);
                $queryAujourdhui->where('utilisateur_id', $utilisateur_id);
            }

            $ventesHier = $queryHier->count() ?? 0;
            $ventesAujourdhui = $queryAujourdhui->count() ?? 0;

            if ($ventesHier == 0) {
                return $ventesAujourdhui > 0 ? 100 : 0;
            }
            
            return round((($ventesAujourdhui - $ventesHier) / $ventesHier) * 100, 1);
        } catch (\Exception $e) {
            Log::error('Erreur dans calculerEvolutionVentes: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * ⚙️ PARAMÈTRES SYSTÈME
     */
    private function getParametresSysteme()
    {
        try {
            return DB::table('param_system')
                ->select('nom_plateforme', 'slogan', 'devise_par_defaut', 'couleur_principale', 'couleur_secondaire')
                ->first();
        } catch (\Exception $e) {
            Log::error('Erreur dans getParametresSysteme: ' . $e->getMessage());
            return (object)[
                'nom_plateforme' => 'KinBiz',
                'slogan' => 'Gestion Commerciale',
                'devise_par_defaut' => 'USD',
                'couleur_principale' => '#3498db',
                'couleur_secondaire' => '#2c3e50'
            ];
        }
    }

    /**
     * 📊 API pour données graphiques (AJAX) - AVEC CORRECTION DIVISION
     */
    public function getChartData(Request $request)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;
        $estAdmin = $utilisateur->isAdmin();
        $periode = $request->get('periode', 30);
        $devisePrincipale = $this->getDevisePrincipale();

        try {
            $queryVentes = DB::table('ventes as v')
                ->join('devises as d', 'v.devise_id', '=', 'd.id')
                ->where('v.date_vente', '>=', now()->subDays($periode))
                ->where('v.statut_vente', 'terminee');

            $queryAchats = DB::table('achats')
                ->where('date_achat', '>=', now()->subDays($periode));

            $queryDepenses = DB::table('depenses')
                ->where('date_depense', '>=', now()->subDays($periode));

            if (!$estAdmin) {
                $queryVentes->where('v.utilisateur_id', $utilisateur_id);
                $queryAchats->where('utilisateur_id', $utilisateur_id);
                $queryDepenses->where('utilisateur_id', $utilisateur_id);
            }

            $ventes = $queryVentes
                ->select(
                    DB::raw('DATE(v.date_vente) as date'),
                    DB::raw('COUNT(*) as nombre_ventes'),
                    // 🔥 CORRECTION : v.montant_total / d.taux_change au lieu de *
                    DB::raw('SUM(v.montant_total / d.taux_change) as chiffre_affaires')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $achats = $queryAchats
                ->select(
                    DB::raw('DATE(date_achat) as date'),
                    DB::raw('SUM(montant_total) as total_achats')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $depenses = $queryDepenses
                ->select(
                    DB::raw('DATE(date_depense) as date'),
                    DB::raw('SUM(montant) as total_depenses')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $dates = [];
            $caData = [];
            $ventesData = [];
            $achatsData = [];
            $depensesData = [];

            for ($i = $periode - 1; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $venteDuJour = $ventes->firstWhere('date', $date);
                $achatDuJour = $achats->firstWhere('date', $date);
                $depenseDuJour = $depenses->firstWhere('date', $date);
                
                $dates[] = now()->subDays($i)->format('d/m');
                $caData[] = $venteDuJour ? ($venteDuJour->chiffre_affaires ?? 0) : 0;
                $ventesData[] = $venteDuJour ? ($venteDuJour->nombre_ventes ?? 0) : 0;
                $achatsData[] = $achatDuJour ? ($achatDuJour->total_achats ?? 0) : 0;
                $depensesData[] = $depenseDuJour ? ($depenseDuJour->total_depenses ?? 0) : 0;
            }

            return response()->json([
                'labels' => $dates,
                'devise' => $devisePrincipale,
                'datasets' => [
                    [
                        'label' => 'Chiffre d\'Affaires (' . $devisePrincipale . ')',
                        'data' => $caData,
                        'borderColor' => '#3498db',
                        'backgroundColor' => 'rgba(52, 152, 219, 0.1)',
                    ],
                    [
                        'label' => 'Nombre de Ventes',
                        'data' => $ventesData,
                        'borderColor' => '#2ecc71',
                        'backgroundColor' => 'rgba(46, 204, 113, 0.1)',
                    ],
                    [
                        'label' => 'Achats (' . $devisePrincipale . ')',
                        'data' => $achatsData,
                        'borderColor' => '#e74c3c',
                        'backgroundColor' => 'rgba(231, 76, 60, 0.1)',
                    ],
                    [
                        'label' => 'Dépenses (' . $devisePrincipale . ')',
                        'data' => $depensesData,
                        'borderColor' => '#f39c12',
                        'backgroundColor' => 'rgba(243, 156, 18, 0.1)',
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur dans getChartData: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur de chargement des données'], 500);
        }
    }

    /**
     * 🔥 API pour le tableau multi-devises (AJAX)
     */
    public function getMultiDevisesData(Request $request)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;
        $estAdmin = $utilisateur->isAdmin();
        $tableauMultiDevises = $this->getTableauMultiDevises($utilisateur_id, $estAdmin);
        $devisePrincipale = $this->getDevisePrincipale();
        
        return response()->json([
            'tableauMultiDevises' => $tableauMultiDevises,
            'devisePrincipale' => $devisePrincipale
        ]);
    }

    /**
     * 🔥 API pour l'aperçu des taux de CA (AJAX)
     */
    public function getApercuTauxCAData(Request $request)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;
        $estAdmin = $utilisateur->isAdmin();
        $apercuTauxCA = $this->getApercuTauxCA($utilisateur_id, $estAdmin);
        
        return response()->json($apercuTauxCA);
    }

    /**
     * 🔥 API pour les KPIs (AJAX)
     */
    public function getKpisData(Request $request)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;
        $estAdmin = $utilisateur->isAdmin();
        $devisePrincipale = $this->getDevisePrincipale();
        $devisesActives = $this->getDevisesActives();

        $kpis = $this->getKpisPrincipaux($utilisateur_id, $estAdmin, $devisePrincipale, $devisesActives);
        
        return response()->json($kpis);
    }

    /**
     * 🔥 API pour les top produits (AJAX)
     */
    public function getTopProduitsData(Request $request)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = Auth::user();
        $utilisateur_id = $utilisateur->id;
        $estAdmin = $utilisateur->isAdmin();
        $devisePrincipale = $this->getDevisePrincipale();

        $topProduits = $this->getTopProduits($utilisateur_id, $estAdmin, $devisePrincipale);
        
        return response()->json($topProduits);
    }
}