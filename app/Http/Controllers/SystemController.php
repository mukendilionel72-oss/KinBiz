<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Devise;
use App\Models\Category;
use Illuminate\View\View;
use App\Models\ParamSystem;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use App\Models\UtilisateurRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\RoleFormRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\CategorieFormRequest;
use App\Http\Requests\UtilisateurFormRequest;
use App\Http\Requests\Param_systemFormRequest;
use App\Http\Requests\UtilisateurRoleFormRequest;

class SystemController extends Controller
{
    /**
     * Dashboard principal du système avec filtres
     */
    public function dashboard(Request $request): View
    {
        // Filtrage des utilisateurs - Recherche uniquement par nom
        $utilisateursQuery = Utilisateur::with('roles');

        if ($request->filled('user_search')) {
            $searchTerm = $request->user_search;
            $utilisateursQuery->where('nom', 'like', '%' . $searchTerm . '%');
        }

        // Tri des utilisateurs
        $userSort = $request->get('user_sort', 'created_at_desc');
        switch ($userSort) {
            case 'nom_asc': 
                $utilisateursQuery->orderBy('nom', 'asc'); 
                break;
            case 'nom_desc': 
                $utilisateursQuery->orderBy('nom', 'desc'); 
                break;
            case 'email_asc': 
                $utilisateursQuery->orderBy('email', 'asc'); 
                break;
            case 'email_desc': 
                $utilisateursQuery->orderBy('email', 'desc'); 
                break;
            case 'created_at_asc': 
                $utilisateursQuery->orderBy('created_at', 'asc'); 
                break;
            default: 
                $utilisateursQuery->orderBy('created_at', 'desc'); 
                break;
        }

        $utilisateurs = $utilisateursQuery->paginate(10);

        // Filtrage des rôles - Recherche uniquement par nom
        $rolesQuery = Role::withCount('utilisateurs');

        if ($request->filled('role_search')) {
            $searchTerm = $request->role_search;
            $rolesQuery->where('nom_role', 'like', '%' . $searchTerm . '%');
        }

        // Tri des rôles
        $roleSort = $request->get('role_sort', 'created_at_desc');
        switch ($roleSort) {
            case 'nom_asc': 
                $rolesQuery->orderBy('nom_role', 'asc'); 
                break;
            case 'nom_desc': 
                $rolesQuery->orderBy('nom_role', 'desc'); 
                break;
            case 'niveau_asc': 
                $rolesQuery->orderBy('niveau_permission', 'asc'); 
                break;
            case 'niveau_desc': 
                $rolesQuery->orderBy('niveau_permission', 'desc'); 
                break;
            case 'created_at_asc': 
                $rolesQuery->orderBy('created_at', 'asc'); 
                break;
            default: 
                $rolesQuery->orderBy('created_at', 'desc'); 
                break;
        }

        $roles = $rolesQuery->paginate(10);

        // Filtrage des assignations - Recherche par utilisateur ou rôle
        $assignationsQuery = UtilisateurRole::with(['utilisateur', 'role']);

        if ($request->filled('assign_search')) {
            $searchTerm = $request->assign_search;
            $assignationsQuery->where(function($q) use ($searchTerm) {
                $q->whereHas('utilisateur', function($userQuery) use ($searchTerm) {
                    $userQuery->where('nom', 'like', '%' . $searchTerm . '%');
                })->orWhereHas('role', function($roleQuery) use ($searchTerm) {
                    $roleQuery->where('nom_role', 'like', '%' . $searchTerm . '%');
                });
            });
        }

        // Tri des assignations - Version optimisée
        $assignSort = $request->get('assign_sort', 'created_at_desc');
        switch ($assignSort) {
            case 'user_asc':
                $assignationsQuery->with(['utilisateur' => function($query) {
                    $query->orderBy('nom', 'asc');
                }]);
                break;
            case 'user_desc':
                $assignationsQuery->with(['utilisateur' => function($query) {
                    $query->orderBy('nom', 'desc');
                }]);
                break;
            case 'role_asc':
                $assignationsQuery->with(['role' => function($query) {
                    $query->orderBy('nom_role', 'asc');
                }]);
                break;
            case 'role_desc':
                $assignationsQuery->with(['role' => function($query) {
                    $query->orderBy('nom_role', 'desc');
                }]);
                break;
            case 'created_at_asc':
                $assignationsQuery->orderBy('created_at', 'asc');
                break;
            default:
                $assignationsQuery->orderBy('created_at', 'desc');
                break;
        }

        $assignations = $assignationsQuery->paginate(10);

        // Filtrage des devises - Recherche par code ou nom
        $devisesQuery = Devise::query();

        if ($request->filled('devise_search')) {
            $searchTerm = $request->devise_search;
            $devisesQuery->where(function($q) use ($searchTerm) {
                $q->where('code_devise', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nom_devise', 'like', '%' . $searchTerm . '%');
            });
        }

        // Tri des devises
        $deviseSort = $request->get('devise_sort', 'created_at_desc');
        switch ($deviseSort) {
            case 'code_asc':
                $devisesQuery->orderBy('code_devise', 'asc');
                break;
            case 'code_desc':
                $devisesQuery->orderBy('code_devise', 'desc');
                break;
            case 'nom_asc':
                $devisesQuery->orderBy('nom_devise', 'asc');
                break;
            case 'nom_desc':
                $devisesQuery->orderBy('nom_devise', 'desc');
                break;
            case 'taux_asc':
                $devisesQuery->orderBy('taux_change', 'asc');
                break;
            case 'taux_desc':
                $devisesQuery->orderBy('taux_change', 'desc');
                break;
            case 'created_at_asc':
                $devisesQuery->orderBy('created_at', 'asc');
                break;
            default:
                $devisesQuery->orderBy('created_at', 'desc');
                break;
        }

        $devises = $devisesQuery->paginate(10);

        // AJOUT : Filtrage des paramètres système
        $parametresQuery = ParamSystem::query();

        if ($request->filled('param_search')) {
            $searchTerm = $request->param_search;
            $parametresQuery->where(function($q) use ($searchTerm) {
                $q->where('nom_plateforme', 'like', '%' . $searchTerm . '%')
                  ->orWhere('slogan', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description_plateforme', 'like', '%' . $searchTerm . '%')
                  ->orWhere('devise_par_defaut', 'like', '%' . $searchTerm . '%');
            });
        }

        // Tri des paramètres
        $paramSort = $request->get('param_sort', 'created_at_desc');
        switch ($paramSort) {
            case 'nom_asc':
                $parametresQuery->orderBy('nom_plateforme', 'asc');
                break;
            case 'nom_desc':
                $parametresQuery->orderBy('nom_plateforme', 'desc');
                break;
            case 'version_asc':
                $parametresQuery->orderBy('version', 'asc');
                break;
            case 'version_desc':
                $parametresQuery->orderBy('version', 'desc');
                break;
            case 'created_at_asc':
                $parametresQuery->orderBy('created_at', 'asc');
                break;
            default:
                $parametresQuery->orderBy('created_at', 'desc');
                break;
        }

        $parametres = $parametresQuery->paginate(10);

        // AJOUT : Filtrage des catégories
        $categoriesQuery = Category::with('utilisateur');

        if ($request->filled('categorie_search')) {
            $searchTerm = $request->categorie_search;
            $categoriesQuery->where(function($q) use ($searchTerm) {
                $q->where('nom_categorie', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // Tri des catégories
        $categorieSort = $request->get('categorie_sort', 'created_at_desc');
        switch ($categorieSort) {
            case 'nom_asc':
                $categoriesQuery->orderBy('nom_categorie', 'asc');
                break;
            case 'nom_desc':
                $categoriesQuery->orderBy('nom_categorie', 'desc');
                break;
            case 'created_at_asc':
                $categoriesQuery->orderBy('created_at', 'asc');
                break;
            default:
                $categoriesQuery->orderBy('created_at', 'desc');
                break;
        }

        $categories = $categoriesQuery->paginate(10);

        // Récupérer tous les rôles pour le filtre dropdown
        $allRoles = Role::orderBy('nom_role')->get();

        return view('KinbizComponents.SystemDash', compact(
            'utilisateurs', 
            'roles', 
            'assignations',
            'devises',
            'parametres',
            'categories', // AJOUT : Inclure les catégories
            'allRoles'
        ));
    }

    /**
     * Recherche intelligente pour les suggestions
     */
    public function searchUniversal(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type', 'universal');
        
        if (strlen($search) < 1) {
            return response()->json(['results' => []]);
        }

        $results = [];

        switch($type) {
            case 'user_search':
                $results = $this->searchUsersUniversal($search);
                break;
            case 'role_search':
                $results = $this->searchRolesUniversal($search);
                break;
            case 'assign_search':
                $results = $this->searchAssignationsUniversal($search);
                break;
            case 'devise_search':
                $results = $this->searchDevisesUniversal($search);
                break;
            case 'param_search':
                $results = $this->searchParametresUniversal($search);
                break;
            case 'categorie_search': // AJOUT : Recherche des catégories
                $results = $this->searchCategoriesUniversal($search);
                break;
            default:
                // Recherche globale
                $results = array_merge(
                    $this->searchUsersUniversal($search),
                    $this->searchRolesUniversal($search),
                    $this->searchAssignationsUniversal($search),
                    $this->searchDevisesUniversal($search),
                    $this->searchParametresUniversal($search),
                    $this->searchCategoriesUniversal($search) // AJOUT
                );
                break;
        }

        return response()->json(['results' => array_slice($results, 0, 8)]);
    }

    /**
     * Recherche des utilisateurs - UNIQUEMENT par nom
     */
    private function searchUsersUniversal($search)
    {
        $users = Utilisateur::where('nom', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return $users->map(function($user) use ($search) {
            return [
                'id' => $user->nom,
                'text' => "👤 {$user->nom}",
                'type' => 'user_search',
                'search_text' => $user->nom,
                'score' => $this->calculateRelevanceScore($user->nom, $search)
            ];
        })
        ->sortByDesc('score')
        ->values()
        ->toArray();
    }

    /**
     * Recherche des rôles - UNIQUEMENT par nom
     */
    private function searchRolesUniversal($search)
    {
        $roles = Role::where('nom_role', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return $roles->map(function($role) use ($search) {
            return [
                'id' => $role->nom_role,
                'text' => "🛡️ {$role->nom_role}",
                'type' => 'role_search',
                'search_text' => $role->nom_role,
                'score' => $this->calculateRelevanceScore($role->nom_role, $search)
            ];
        })
        ->sortByDesc('score')
        ->values()
        ->toArray();
    }

    /**
     * Recherche des assignations
     */
    private function searchAssignationsUniversal($search)
    {
        $users = Utilisateur::where('nom', 'like', "%{$search}%")
            ->limit(5)
            ->get()
            ->map(function($user) use ($search) {
                return [
                    'id' => $user->nom,
                    'text' => "🔗 Utilisateur: {$user->nom}",
                    'type' => 'assign_search',
                    'search_text' => $user->nom,
                    'score' => $this->calculateRelevanceScore($user->nom, $search)
                ];
            });

        $roles = Role::where('nom_role', 'like', "%{$search}%")
            ->limit(5)
            ->get()
            ->map(function($role) use ($search) {
                return [
                    'id' => $role->nom_role,
                    'text' => "🔗 Rôle: {$role->nom_role}",
                    'type' => 'assign_search',
                    'search_text' => $role->nom_role,
                    'score' => $this->calculateRelevanceScore($role->nom_role, $search)
                ];
            });

        return array_merge($users->toArray(), $roles->toArray());
    }

    /**
     * Recherche des devises
     */
    private function searchDevisesUniversal($search)
    {
        $devises = Devise::where('code_devise', 'like', "%{$search}%")
            ->orWhere('nom_devise', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return $devises->map(function($devise) use ($search) {
            return [
                'id' => $devise->code_devise,
                'text' => "💰 {$devise->code_devise} - {$devise->nom_devise}",
                'type' => 'devise_search',
                'search_text' => $devise->code_devise,
                'score' => $this->calculateRelevanceScore($devise->code_devise, $search)
            ];
        })
        ->sortByDesc('score')
        ->values()
        ->toArray();
    }

    /**
     * Recherche des paramètres système
     */
    private function searchParametresUniversal($search)
    {
        $parametres = ParamSystem::where('nom_plateforme', 'like', "%{$search}%")
            ->orWhere('slogan', 'like', "%{$search}%")
            ->orWhere('devise_par_defaut', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return $parametres->map(function($parametre) use ($search) {
            return [
                'id' => $parametre->nom_plateforme,
                'text' => "⚙️ {$parametre->nom_plateforme}",
                'type' => 'param_search',
                'search_text' => $parametre->nom_plateforme,
                'score' => $this->calculateRelevanceScore($parametre->nom_plateforme, $search)
            ];
        })
        ->sortByDesc('score')
        ->values()
        ->toArray();
    }

    /**
     * AJOUT : Recherche des catégories
     */
    private function searchCategoriesUniversal($search)
    {
        $categories = Category::where('nom_categorie', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return $categories->map(function($categorie) use ($search) {
            return [
                'id' => $categorie->nom_categorie,
                'text' => "🏷️ {$categorie->nom_categorie}",
                'type' => 'categorie_search',
                'search_text' => $categorie->nom_categorie,
                'score' => $this->calculateRelevanceScore($categorie->nom_categorie, $search)
            ];
        })
        ->sortByDesc('score')
        ->values()
        ->toArray();
    }

    /**
     * Calcul de score de pertinence
     */
    private function calculateRelevanceScore($primary, $search)
    {
        $score = 0;
        $searchLower = strtolower($search);
        $primaryLower = strtolower($primary);
        
        // Boost si le terme commence par la recherche
        if (str_starts_with($primaryLower, $searchLower)) {
            $score += 20;
        }
        
        // Boost si contient exactement le terme
        if (str_contains($primaryLower, $searchLower)) {
            $score += 10;
        }
        
        // Préfère les résultats plus courts (plus précis)
        $score += (50 - min(strlen($primary), 50));
        
        return $score;
    }

    /**
     * Méthodes pour la compatibilité des routes
     */
    public function searchUsers(Request $request)
    {
        return $this->searchUniversal($request);
    }

    public function searchRoles(Request $request)
    {
        return $this->searchUniversal($request);
    }

    public function searchAssignations(Request $request)
    {
        return $this->searchUniversal($request);
    }

    public function searchDevises(Request $request)
    {
        return $this->searchUniversal($request);
    }

    public function searchParametres(Request $request)
    {
        return $this->searchUniversal($request);
    }

    public function searchCategories(Request $request) // AJOUT
    {
        return $this->searchUniversal($request);
    }

    /**
     * Affiche les détails d'un utilisateur
     */
    public function show($id): View
    {
        $utilisateur = Utilisateur::with('roles')->findOrFail($id);
        return view('kinbizComponents.utilisateursinfos', ['utilisateur' => $utilisateur]);
    }

    /**
     * Affiche le formulaire de création d'un utilisateur
     */
    public function create(): View
    {
        $roles = Role::orderBy('nom_role')->get();
        return view('kinbizComponents.FormUtilisateur', compact('roles'));
    }

    /**
     * Affiche le formulaire de modification d'un utilisateur
     */
    public function edit($id): View
    {
        $utilisateur = Utilisateur::with('roles')->findOrFail($id);
        $roles = Role::orderBy('nom_role')->get();
        return view('kinbizComponents.FormUtilisateur', compact('utilisateur', 'roles'));
    }

    /**
     * Stocke un nouvel utilisateur dans la base de données
     */
    public function store(UtilisateurFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $data = $req->validated();

            // Gestion de l'image
            if ($req->hasFile('imageUrl')) {
                $data['imageUrl'] = $this->handleImageUpload($req->file('imageUrl'));
            }

            // Hash du mot de passe si présent
            if (!empty($data['mot_de_passe'])) {
                $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);
            }

            $utilisateur = Utilisateur::create($data);
            
            // Gestion des rôles si présents
            if ($req->has('roles')) {
                $utilisateur->roles()->sync($req->roles);
            }
            
            DB::commit();
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Utilisateur créé avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour un utilisateur existant
     */
    public function update(UtilisateurFormRequest $req, $id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $utilisateur = Utilisateur::findOrFail($id);
            $data = $req->validated();

            // Gestion de l'image
            if ($req->hasFile('imageUrl')) {
                // Suppression de l'ancienne image si elle existe
                if ($utilisateur->imageUrl && Storage::disk('public')->exists($utilisateur->imageUrl)) {
                    Storage::disk('public')->delete($utilisateur->imageUrl);
                }
                $data['imageUrl'] = $this->handleImageUpload($req->file('imageUrl'));
            }

            // Hash du mot de passe seulement si fourni
            if (!empty($data['mot_de_passe'])) {
                $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);
            } else {
                // Si le mot de passe n'est pas fourni, on le retire pour ne pas écraser l'ancien
                unset($data['mot_de_passe']);
            }

            $utilisateur->update($data);
            
            // Gestion des rôles si présents
            if ($req->has('roles')) {
                $utilisateur->roles()->sync($req->roles);
            }
            
            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Utilisateur modifié avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de l\'utilisateur: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour rapidement un utilisateur (pour les modifications rapides)
     */
    public function updateSpeed(Request $req, $id)
    {
        try {
            $utilisateur = Utilisateur::findOrFail($id);
            
            $utilisateur->update($req->all());

            return response()->json([
                'isSuccess' => true,
                'data' => $utilisateur->fresh(),
                'message' => 'Utilisateur mis à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime un utilisateur
     */
    public function delete($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $utilisateur = Utilisateur::findOrFail($id);
            
            // Suppression de l'image si elle existe
            if ($utilisateur->imageUrl && Storage::disk('public')->exists($utilisateur->imageUrl)) {
                Storage::disk('public')->delete($utilisateur->imageUrl);
            }
            
            // Détacher les rôles avant suppression
            $utilisateur->roles()->detach();
            
            $utilisateur->delete();
            
            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Utilisateur supprimé avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors de la suppression de l\'utilisateur: ' . $e->getMessage());
        }
    }

    /**
     * Gère l'upload des images dans un dossier spécifique au controller
     */
    private function handleImageUpload(\Illuminate\Http\UploadedFile $image): string
    {
        try {
            // Créer un dossier spécifique pour les images des utilisateurs
            $dossier = 'utilisateurs';
            
            // S'assurer que le dossier existe
            if (!Storage::disk('public')->exists($dossier)) {
                Storage::disk('public')->makeDirectory($dossier);
            }

            // Validation du type MIME pour plus de sécurité
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($image->getMimeType(), $allowedMimes)) {
                throw new \Exception('Type de fichier non autorisé');
            }

            // Validation de la taille (max 5MB)
            if ($image->getSize() > 5 * 1024 * 1024) {
                throw new \Exception('L\'image est trop volumineuse (max 5MB)');
            }

            // Générer un nom unique pour l'image
            $imageName = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();
            
            // Stocker l'image dans le dossier utilisateurs
            $image->storeAs($dossier, $imageName, 'public');
            
            // Retourner le chemin relatif
            return $dossier . '/' . $imageName;
            
        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de l\'upload de l\'image: ' . $e->getMessage());
        }
    }

    /**
     * Affiche les détails d'un rôle
     */
    public function showRoles($id): View
    {
        $role = Role::with('utilisateurs')->findOrFail($id);
        return view('kinbizComponents.RolesInfos', compact('role'));
    }

    /**
     * Affiche le formulaire de création d'un rôle
     */
    public function createRoles(): View
    {
        return view('kinbizComponents.FormRoles');
    }

    /**
     * Affiche le formulaire de modification d'un rôle
     */
    public function editRoles($id): View
    {
        $role = Role::findOrFail($id);
        return view('kinbizComponents.FormRoles', compact('role'));
    }

    /**
     * Stocke un nouveau rôle dans la base de données
     */
    public function storeRoles(RoleFormRequest $req): RedirectResponse
    {
        try {
            $data = $req->validated();
            
            // Détection automatique si niveau non spécifié
            if (!isset($data['niveau_permission'])) {
                $roleTemporaire = new Role($data);
                $data['niveau_permission'] = $roleTemporaire->niveau_permission;
            }

            $role = Role::create($data);
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Rôle créé avec succès - Niveau auto-détecté: ' . $role->niveau_permission);
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du rôle: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour un rôle existant dans la base de données
     */
    public function updateRoles(RoleFormRequest $req, $id): RedirectResponse
    {
        try {
            $role = Role::findOrFail($id);
            $data = $req->validated();

            $role->update($data);

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Rôle modifié avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification du rôle: ' . $e->getMessage());
        }
    }

    /**
     * API pour détection automatique du niveau de permission
     */
    public function detecterNiveauRoles(Request $request)
    {
        $request->validate(['nom_role' => 'required|string']);
        
        try {
            $role = new Role(['nom_role' => $request->nom_role]);
            $niveau = $role->niveau_permission;
            $description = $role->description_permissions;

            return response()->json([
                'success' => true,
                'niveau_permission' => $niveau,
                'description' => $description,
                'regles_acces' => $role->regles_acces
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la détection du niveau: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Met à jour rapidement un rôle (méthode speed)
     */
    public function updateSpeedRoles(Request $request, $id)
    {
        try {
            $role = Role::findOrFail($id);
            
            $request->validate([
                'nom_role' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'niveau_permission' => 'sometimes|integer|min:1|max:5'
            ]);

            $role->update($request->all());

            return response()->json([
                'isSuccess' => true,
                'data' => $role->fresh(),
                'message' => 'Rôle mis à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime un rôle
     */
    public function deleteRoles($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $role = Role::findOrFail($id);
            
            // Vérifier si le rôle est utilisé par des utilisateurs
            if ($role->utilisateurs()->count() > 0) {
                return redirect()->route('admin.system.dashboard')
                    ->with('error', 'Impossible de supprimer ce rôle car il est assigné à des utilisateurs.');
            }

            $role->delete();
            
            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Rôle supprimé avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors de la suppression du rôle: ' . $e->getMessage());
        }
    }

    /**
     * Affiche les détails d'une assignation rôle-utilisateur
     */
    public function showUtilisateurRole($id): View
    {
        $utilisateurRole = UtilisateurRole::with(['utilisateur', 'role'])->findOrFail($id);
        return view('kinbizComponents.UtilisateurRolesInfos', compact('utilisateurRole'));
    }

    /**
     * Affiche le formulaire de modification d'une assignation
     */
    public function editUtilisateurRole($id): View
    {
        $utilisateurRole = UtilisateurRole::findOrFail($id);
        $utilisateurs = Utilisateur::orderBy('nom')->get();
        $roles = Role::orderBy('nom_role')->get();
        
        return view('kinbizComponents.FormUtilisateurRole', compact('utilisateurRole', 'utilisateurs', 'roles'));
    }

    /**
     * Affiche le formulaire de création d'une assignation
     */
    public function createUtilisateurRole(): View
    {
        $utilisateurs = Utilisateur::orderBy('nom')->get();
        $roles = Role::orderBy('nom_role')->get();
        
        return view('kinbizComponents.FormUtilisateurRole', compact('utilisateurs', 'roles'));
    }

    /**
     * Stocke une nouvelle assignation rôle-utilisateur
     */
    public function storeUtilisateurRole(UtilisateurRoleFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $data = $req->validated();
            
            // Vérifier si la combinaison existe déjà
            $existing = UtilisateurRole::where('utilisateur_id', $data['utilisateur_id'])
                                      ->where('role_id', $data['role_id'])
                                      ->first();
            
            if ($existing) {
                return redirect()->back()
                                ->withInput()
                                ->withErrors(['error' => 'Cette assignation existe déjà.']);
            }

            $utilisateurRole = UtilisateurRole::create($data);
            
            DB::commit();
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Assignation créée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de l\'assignation: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour une assignation existante
     */
    public function updateUtilisateurRole(UtilisateurRoleFormRequest $req, $id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $utilisateurRole = UtilisateurRole::findOrFail($id);
            $data = $req->validated();
            
            // Vérifier si une autre assignation existe avec la même combinaison
            $existing = UtilisateurRole::where('utilisateur_id', $data['utilisateur_id'])
                                      ->where('role_id', $data['role_id'])
                                      ->where('id', '!=', $utilisateurRole->id)
                                      ->first();
            
            if ($existing) {
                return redirect()->back()
                                ->withInput()
                                ->withErrors(['error' => 'Cette assignation existe déjà pour un autre enregistrement.']);
            }

            $utilisateurRole->update($data);
            
            DB::commit();
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Assignation modifiée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de l\'assignation: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour rapidement une assignation
     */
    public function updateSpeedUtilisateurRole(Request $req, $id)
    {
        try {
            $utilisateurRole = UtilisateurRole::findOrFail($id);
            
            $utilisateurRole->update($req->all());

            return response()->json([
                'isSuccess' => true,
                'data' => $utilisateurRole->fresh(),
                'message' => 'Assignation mise à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime une assignation
     */
    public function deleteUtilisateurRole($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $utilisateurRole = UtilisateurRole::findOrFail($id);
            $utilisateurRole->delete();
            
            DB::commit();
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Assignation supprimée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors de la suppression de l\'assignation: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // MÉTHODES POUR LES DEVISES - CORRECTION APPLIQUÉE
    // =========================================================================

    /**
     * Gestion des devises - Afficher les détails
     */
    public function showDevise($id): View
    {
        $devise = Devise::findOrFail($id);
        return view('kinbizComponents.devisesinfos', compact('devise'));
    }

    /**
     * Affiche le formulaire de création d'une devise
     */
    public function createDevise(): View
    {
        return view('kinbizComponents.FormDevise');
    }

    /**
     * Affiche le formulaire de modification d'une devise
     */
    public function editDevise($id): View
    {
        $devise = Devise::findOrFail($id);
        return view('kinbizComponents.FormDevise', compact('devise'));
    }

    /**
     * Stocke une nouvelle devise dans la base de données
     */
    public function storeDevise(Request $req): RedirectResponse
    {
        try {
            $data = $req->validate([
                'code_devise' => 'required|string|max:3|unique:devises',
                'nom_devise' => 'required|string|max:255',
                'symbole' => 'required|string|max:10',
                'taux_change' => 'required|numeric|min:0.0001',
                'est_devise_base' => 'boolean',
                'est_active' => 'boolean'
            ]);

            // Si c'est une devise de base, désactiver les autres devises de base
            if ($req->has('est_devise_base') && $req->est_devise_base) {
                Devise::where('est_devise_base', true)->update(['est_devise_base' => false]);
            }

            Devise::create($data);

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Devise créée avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la devise: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour une devise existante - CORRECTION APPLIQUÉE
     */
    public function updateDevise(Request $req, $id): RedirectResponse
    {
        try {
            $devise = Devise::findOrFail($id);
            
            $data = $req->validate([
                'code_devise' => 'required|string|max:3|unique:devises,code_devise,' . $id,
                'nom_devise' => 'required|string|max:255',
                'symbole' => 'required|string|max:10',
                'taux_change' => 'required|numeric|min:0.0001',
                'est_devise_base' => 'boolean',
                'est_active' => 'boolean'
            ]);

            // Si c'est une devise de base, désactiver les autres devises de base
            if ($req->has('est_devise_base') && $req->est_devise_base) {
                Devise::where('est_devise_base', true)
                      ->where('id', '!=', $id)
                      ->update(['est_devise_base' => false]);
                
                // SUPPRIMÉ : Ne plus forcer le taux de change à 1.0000
                // Le taux de change reste celui saisi par l'utilisateur
            }

            $devise->update($data);

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Devise modifiée avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la devise: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour rapidement une devise - CORRECTION APPLIQUÉE
     */
    public function updateSpeedDevise(Request $req, $id)
    {
        try {
            $devise = Devise::findOrFail($id);
            
            // Validation pour les mises à jour rapides
            $validatedData = $req->validate([
                'code_devise' => 'sometimes|string|max:3',
                'nom_devise' => 'sometimes|string|max:255',
                'symbole' => 'sometimes|string|max:10',
                'taux_change' => 'sometimes|numeric|min:0.0001',
                'est_devise_base' => 'sometimes|boolean',
                'est_active' => 'sometimes|boolean'
            ]);

            // Si c'est une devise de base, désactiver les autres
            if (isset($validatedData['est_devise_base']) && $validatedData['est_devise_base']) {
                Devise::where('est_devise_base', true)
                      ->where('id', '!=', $id)
                      ->update(['est_devise_base' => false]);
                
                // SUPPRIMÉ : Ne plus forcer le taux à 1.0000
                // Le taux de change reste celui saisi par l'utilisateur
            }

            $devise->update($validatedData);

            return response()->json([
                'isSuccess' => true,
                'data' => $devise->fresh(),
                'message' => 'Devise mise à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime une devise (méthode backend sécurisée)
     */
    public function deleteDevise($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $devise = Devise::findOrFail($id);
            
            // Vérifications de sécurité
            if (!$this->canDeleteDevise($devise)) {
                return redirect()->route('admin.system.dashboard')
                    ->with('error', $this->getDeviseDeletionErrorMessage($devise));
            }

            // Au lieu de supprimer, on retire de la table active
            $this->softRemoveDevise($devise);
            
            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Devise retirée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors du retrait de la devise: ' . $e->getMessage());
        }
    }

    /**
     * Vérifie si une devise peut être supprimée
     */
    private function canDeleteDevise(Devise $devise): bool
    {
        // Ne pas supprimer la dernière devise
        if (Devise::where('est_active', true)->count() <= 1) {
            return false;
        }

        // Ne pas supprimer la devise de base
        if ($devise->est_devise_base) {
            return false;
        }

        // Vérifier les contraintes d'intégrité
        return $this->checkDeviseIntegrityConstraints($devise);
    }

    /**
     * Vérifie les contraintes d'intégrité référentielles
     */
    private function checkDeviseIntegrityConstraints(Devise $devise): bool
    {
        try {
            // Vérifier si la devise est utilisée dans la table fournisseurs
            if (DB::table('fournisseurs')->where('devise_id', $devise->id)->exists()) {
                return false;
            }

            // Vérifier d'autres tables qui pourraient référencer la devise
            if (DB::table('transactions')->where('devise_id', $devise->id)->exists()) {
                return false;
            }

            if (DB::table('factures')->where('devise_id', $devise->id)->exists()) {
                return false;
            }

            return true;
            
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Retourne le message d'erreur approprié pour la suppression
     */
    private function getDeviseDeletionErrorMessage(Devise $devise): string
    {
        // Dernière devise active
        if (Devise::where('est_active', true)->count() <= 1) {
            return 'Impossible de retirer la dernière devise active du système.';
        }

        // Devise de base
        if ($devise->est_devise_base) {
            return 'Impossible de retirer la devise de base. Veuillez d\'abord définir une autre devise comme base.';
        }

        // Vérifier les contraintes spécifiques
        if (DB::table('fournisseurs')->where('devise_id', $devise->id)->exists()) {
            return 'Impossible de retirer cette devise car elle est utilisée par des fournisseurs.';
        }

        if (DB::table('transactions')->where('devise_id', $devise->id)->exists()) {
            return 'Impossible de retirer cette devise car elle est utilisée dans des transactions.';
        }

        if (DB::table('factures')->where('devise_id', $devise->id)->exists()) {
            return 'Impossible de retirer cette devise car elle est utilisée dans des factures.';
        }

        return 'Impossible de retirer cette devise pour des raisons de sécurité.';
    }

    /**
     * Retire une devise de manière sécurisée (soft removal)
     */
    private function softRemoveDevise(Devise $devise): void
    {
        // Marquer la devise comme inactive au lieu de la supprimer
        $devise->update([
            'est_active' => false,
            'code_devise' => $devise->code_devise . '_archived_' . time(),
            'nom_devise' => $devise->nom_devise . ' (Archivée)'
        ]);
    }

    /**
     * Archive une devise (méthode alternative)
     */
    private function archiveDevise(Devise $devise): void
    {
        // Créer un enregistrement dans une table d'archive
        DB::table('devises_archive')->insert([
            'ancien_id' => $devise->id,
            'code_devise' => $devise->code_devise,
            'nom_devise' => $devise->nom_devise,
            'symbole' => $devise->symbole,
            'taux_change' => $devise->taux_change,
            'est_devise_base' => $devise->est_devise_base,
            'est_active' => false,
            'created_at' => $devise->created_at,
            'updated_at' => now(),
            'archived_at' => now()
        ]);

        // Supprimer l'original seulement après archivage
        $devise->delete();
    }

    /**
     * API pour vérifier si une devise peut être supprimée (pour le frontend)
     */
    public function checkDeviseDeletion($id)
    {
        try {
            $devise = Devise::findOrFail($id);
            $canDelete = $this->canDeleteDevise($devise);
            
            return response()->json([
                'canDelete' => $canDelete,
                'message' => $canDelete ? 
                    'La devise peut être retirée.' : 
                    $this->getDeviseDeletionErrorMessage($devise)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Erreur lors de la vérification: ' . $e->getMessage()
            ], 500);
        }
    }

    // =========================================================================
    // MÉTHODES POUR LES PARAMÈTRES SYSTÈME
    // =========================================================================

    /**
     * Affiche les détails des paramètres système
     */
    public function showParametres($id): View
    {
        $param_system = ParamSystem::findOrFail($id);
        return view('kinbizComponents.ParametresInfos', ['param_system' => $param_system]);
    }

    /**
     * Affiche le formulaire de création des paramètres système
     */
    public function createParametres()
    {
        // Vérifier s'il existe déjà des paramètres
        $existingParams = ParamSystem::first();
        if ($existingParams) {
            return redirect()->route('kinbizComponents.FormParametreSysteme', ['id' => $existingParams->id])->with('info', 'Des paramètres système existent déjà. Vous pouvez les modifier ici.');
        }

        return view('param_systems/create');
    }

    /**
     * Affiche le formulaire de modification des paramètres système
     */
    public function editParametres($id): View
    {
        $paramSystem = ParamSystem::findOrFail($id);
        return view('kinbizComponents.FormParametreSysteme', compact('paramSystem'));
    }

    /**
     * Stocke de nouveaux paramètres système
     */
    public function storeParametres(Param_systemFormRequest $req): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $data = $req->validated();

            // Vérifier s'il existe déjà des paramètres système
            $existingParams = ParamSystem::first();
            if ($existingParams) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Des paramètres système existent déjà. Veuillez les modifier plutôt que d\'en créer de nouveaux.');
            }

            // Gestion du logo
            if ($req->hasFile('logo_plateforme')) {
                $data['logo_plateforme'] = $this->handleParamSystemImageUpload($req->file('logo_plateforme'), 'logo');
            }

            // Gestion du favicon
            if ($req->hasFile('favicon_plateforme')) {
                $data['favicon_plateforme'] = $this->handleParamSystemImageUpload($req->file('favicon_plateforme'), 'favicon');
            }

            // Formatage des couleurs (ajouter # si absent)
            if (!empty($data['couleur_principale']) && !str_starts_with($data['couleur_principale'], '#')) {
                $data['couleur_principale'] = '#' . $data['couleur_principale'];
            }

            if (!empty($data['couleur_secondaire']) && !str_starts_with($data['couleur_secondaire'], '#')) {
                $data['couleur_secondaire'] = '#' . $data['couleur_secondaire'];
            }

            $param_system = ParamSystem::create($data);
            
            DB::commit();
            
            return redirect()->route('paramSystem.show', ['id' => $param_system->id])
                ->with('success', 'Paramètres système créés avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création des paramètres système: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour les paramètres système existants
     */
    public function updateParametres(Param_systemFormRequest $req, $id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $param_system = ParamSystem::findOrFail($id);
            $data = $req->validated();

            // Gestion du logo
            if ($req->hasFile('logo_plateforme')) {
                // Suppression de l'ancien logo s'il existe
                if ($param_system->logo_plateforme && Storage::disk('public')->exists($param_system->logo_plateforme)) {
                    Storage::disk('public')->delete($param_system->logo_plateforme);
                }
                $data['logo_plateforme'] = $this->handleParamSystemImageUpload($req->file('logo_plateforme'), 'logo');
            } else {
                // Conserver l'ancien logo si aucun nouveau n'est uploadé
                $data['logo_plateforme'] = $param_system->logo_plateforme;
            }

            // Gestion du favicon
            if ($req->hasFile('favicon_plateforme')) {
                // Suppression de l'ancien favicon s'il existe
                if ($param_system->favicon_plateforme && Storage::disk('public')->exists($param_system->favicon_plateforme)) {
                    Storage::disk('public')->delete($param_system->favicon_plateforme);
                }
                $data['favicon_plateforme'] = $this->handleParamSystemImageUpload($req->file('favicon_plateforme'), 'favicon');
            } else {
                // Conserver l'ancien favicon si aucun nouveau n'est uploadé
                $data['favicon_plateforme'] = $param_system->favicon_plateforme;
            }

            $param_system->update($data);

            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Paramètres système modifiés avec succès');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification des paramètres système: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour rapidement les paramètres système (méthode speed)
     */
    public function updateSpeedParametres(ParamSystem $param_system, Request $req)
    {
        DB::beginTransaction();
        
        try {
            $data = $req->all();

            // Validation basique pour les mises à jour rapides
            $validatedData = [];
            
            if (isset($data['nom_plateforme'])) {
                $validatedData['nom_plateforme'] = $data['nom_plateforme'];
            }
            
            if (isset($data['version'])) {
                $validatedData['version'] = $data['version'];
            }
            
            if (isset($data['devise_par_defaut'])) {
                $validatedData['devise_par_defaut'] = $data['devise_par_defaut'];
            }
            
            if (isset($data['maintenance_mode'])) {
                $validatedData['maintenance_mode'] = filter_var($data['maintenance_mode'], FILTER_VALIDATE_BOOLEAN);
            }

            // Ajouter d'autres champs fréquemment modifiés
            if (isset($data['notifier_stock_faible'])) {
                $validatedData['notifier_stock_faible'] = filter_var($data['notifier_stock_faible'], FILTER_VALIDATE_BOOLEAN);
            }

            if (isset($data['notifier_stock_epuise'])) {
                $validatedData['notifier_stock_epuise'] = filter_var($data['notifier_stock_epuise'], FILTER_VALIDATE_BOOLEAN);
            }

            if (isset($data['notifier_ventes_journalieres'])) {
                $validatedData['notifier_ventes_journalieres'] = filter_var($data['notifier_ventes_journalieres'], FILTER_VALIDATE_BOOLEAN);
            }

            $param_system->update($validatedData);

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'data' => $param_system->fresh(),
                'message' => 'Paramètres système mis à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime les paramètres système
     */
    public function deleteParametres(ParamSystem $param_system): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            // Suppression des images si elles existent
            if ($param_system->logo_plateforme && Storage::disk('public')->exists($param_system->logo_plateforme)) {
                Storage::disk('public')->delete($param_system->logo_plateforme);
            }
            
            if ($param_system->favicon_plateforme && Storage::disk('public')->exists($param_system->favicon_plateforme)) {
                Storage::disk('public')->delete($param_system->favicon_plateforme);
            }
            
            $param_system->delete();

            DB::commit();

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Paramètres système supprimés avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors de la suppression des paramètres système: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // MÉTHODES UTILITAIRES POUR LES PARAMÈTRES SYSTÈME
    // =========================================================================

    /**
     * Gère l'upload des images pour les paramètres système
     */
    private function handleParamSystemImageUpload(\Illuminate\Http\UploadedFile $image, string $type = 'logo'): string
    {
        try {
            // Créer un dossier spécifique pour les images des paramètres système
            $dossier = 'param_system';
            
            // S'assurer que le dossier existe
            if (!Storage::disk('public')->exists($dossier)) {
                Storage::disk('public')->makeDirectory($dossier);
            }

            // Validation du type MIME selon le type d'image
            if ($type === 'logo') {
                $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'];
                $maxSize = 2 * 1024 * 1024; // 2MB pour les logos
            } else {
                $allowedMimes = ['image/x-icon', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'];
                $maxSize = 1 * 1024 * 1024; // 1MB pour les favicons
            }

            if (!in_array($image->getMimeType(), $allowedMimes)) {
                throw new \Exception('Type de fichier non autorisé pour ' . $type . '. Types autorisés: ' . implode(', ', $allowedMimes));
            }

            // Validation de la taille
            if ($image->getSize() > $maxSize) {
                throw new \Exception('L\'image est trop volumineuse. Taille max: ' . ($maxSize / 1024 / 1024) . 'MB');
            }

            // Générer un nom unique pour l'image
            $extension = $image->getClientOriginalExtension();
            $imageName = $type . '_' . uniqid() . '_' . time() . '.' . $extension;
            
            // Stocker l'image dans le dossier param_system
            $image->storeAs($dossier, $imageName, 'public');
            
            // Retourner le chemin relatif
            return $dossier . '/' . $imageName;
            
        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de l\'upload de l\'image (' . $type . '): ' . $e->getMessage());
        }
    }

    /**
     * API pour supprimer une image spécifique des paramètres système
     */
    public function deleteImage(ParamSystem $param_system, Request $request)
    {
        DB::beginTransaction();
        
        try {
            $request->validate([
                'image_type' => 'required|in:logo_plateforme,favicon_plateforme'
            ]);

            $imageType = $request->image_type;
            $imagePath = $param_system->$imageType;

            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
                
                // Mettre à jour le champ correspondant à null
                $param_system->update([$imageType => null]);
            }

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'message' => 'Image supprimée avec succès',
                'image_type' => $imageType
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la suppression de l\'image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API pour réinitialiser les paramètres système aux valeurs par défaut
     */
    public function resetToDefaults(ParamSystem $param_system)
    {
        DB::beginTransaction();
        
        try {
            $defaults = [
                'nom_plateforme' => 'KinBiz',
                'slogan' => 'Votre solution de gestion commerciale complète',
                'description_plateforme' => 'KinBiz est une plateforme de gestion de stock et de ventes conçue pour les petites et moyennes entreprises en RDC',
                'version' => '1.0.0',
                'email_contact' => 'contact@kinbiz.cd',
                'telephone_contact' => '+243 81 12 34 567',
                'adresse_physique' => 'Avenue du Commerce, Gombe, Kinshasa - RDC',
                'site_web' => 'https://kinbiz.cd',
                'devise_par_defaut' => 'USD',
                'fuseau_horaire' => 'Africa/Kinshasa',
                'format_date' => 'd/m/Y',
                'langue_par_defaut' => 'fr',
                'taux_tva' => 16.00,
                'seuil_alerte_stock' => 5,
                'marge_beneficiaire_min' => 20.00,
                'notifier_stock_faible' => true,
                'notifier_stock_epuise' => true,
                'notifier_ventes_journalieres' => true,
                'couleur_principale' => '#3498db',
                'couleur_secondaire' => '#2ecc71',
                'duree_session' => 120,
                'tentatives_connexion' => 3,
                'maintenance_mode' => false,
                'message_maintenance' => null,
            ];

            $param_system->update($defaults);

            DB::commit();

            return response()->json([
                'isSuccess' => true,
                'message' => 'Paramètres système réinitialisés aux valeurs par défaut',
                'data' => $param_system->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la réinitialisation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API pour vérifier l'existence des paramètres système
     */
    public function checkExistence()
    {
        try {
            $exists = ParamSystem::exists();
            $params = $exists ? ParamSystem::first() : null;

            return response()->json([
                'exists' => $exists,
                'data' => $params,
                'message' => $exists ? 
                    'Paramètres système existants' : 
                    'Aucun paramètre système configuré'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'exists' => false,
                'message' => 'Erreur lors de la vérification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger une image spécifique des paramètres système
     */
    public function downloadImage(ParamSystem $param_system, $imageType)
    {
        try {
            if (!in_array($imageType, ['logo_plateforme', 'favicon_plateforme'])) {
                abort(404, 'Type d\'image non valide');
            }

            $imagePath = $param_system->$imageType;

            if (!$imagePath || !Storage::disk('public')->exists($imagePath)) {
                abort(404, 'Image non trouvée');
            }

            return response()->download(
                Storage::disk('public')->path($imagePath),
                $imageType . '.' . pathinfo($imagePath, PATHINFO_EXTENSION)
            );
            
        } catch (\Exception $e) {
            abort(404, 'Erreur lors du téléchargement: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // MÉTHODES POUR LES CATÉGORIES
    // =========================================================================

    /**
     * Affiche les détails d'une catégorie
     */
    public function showCategory($id): View
    {
        $categorie = Category::with('utilisateur')->findOrFail($id);
        return view('KinbizComponents.CategoryInfos', compact('categorie'));
    }

    /**
     * Affiche le formulaire de création d'une catégorie
     */
    public function createCategory(): View
    {
        $utilisateurs = Utilisateur::all();
        return view('KinbizComponents.FormCategory', compact('utilisateurs'));
    }

    /**
     * Affiche le formulaire de modification d'une catégorie
     */
    public function editCategory($id): View
    {
        $categorie = Category::findOrFail($id);
        $utilisateurs = Utilisateur::all();
        return view('KinbizComponents.FormCategory', compact('categorie', 'utilisateurs'));
    }

    /**
     * Stocke une nouvelle catégorie dans la base de données
     */
    public function storeCategory(CategorieFormRequest $req): RedirectResponse
    {
        try {
            $data = $req->validated();
            $categorie = Category::create($data);
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Catégorie créée avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la catégorie: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour une catégorie existante
     */
    public function updateCategory(CategorieFormRequest $req, $id): RedirectResponse
    {
        try {
            $categorie = Category::findOrFail($id);
            $data = $req->validated();
            $categorie->update($data);

            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Catégorie modifiée avec succès');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la catégorie: ' . $e->getMessage());
        }
    }

    /**
     * Met à jour rapidement une catégorie
     */
    public function updateSpeedCategory(Request $req, $id)
    {
        try {
            $categorie = Category::findOrFail($id);
            $categorie->update($req->all());

            return response()->json([
                'isSuccess' => true,
                'data' => $categorie->fresh(),
                'message' => 'Catégorie mise à jour avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime une catégorie
     */
    public function deleteCategory($id): RedirectResponse
    {
        DB::beginTransaction();
        
        try {
            $categorie = Category::findOrFail($id);
            $categorie->delete();
            
            DB::commit();
            
            return redirect()->route('admin.system.dashboard')
                ->with('success', 'Catégorie supprimée avec succès');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.system.dashboard')
                ->with('error', 'Erreur lors de la suppression de la catégorie: ' . $e->getMessage());
        }
    }
}