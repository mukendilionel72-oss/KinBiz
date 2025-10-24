<?php

namespace App\Http\Controllers;

use App\Http\Requests\UtilisateurFormRequest;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    /**
     * Afficher le profil de l'utilisateur connecté
     */
    public function show(Request $request)
    {
        $user = $request->user();
        return view('KinbizComponents.Profile', compact('user')); // Remplacez par le nom de votre vue
    }

    /**
     * Mettre à jour le profil de l'utilisateur connecté
     */
    public function updateProfile(UtilisateurFormRequest $request)
    {
        try {
            $user = $request->user();
            $data = $request->validated();

            // Gestion de l'upload de l'image
            if ($request->hasFile('imageUrl')) {
                // Supprimer l'ancienne image si elle existe
                if ($user->imageUrl && Storage::disk('public')->exists($user->imageUrl)) {
                    Storage::disk('public')->delete($user->imageUrl);
                }

                // Stocker la nouvelle image
                $imagePath = $request->file('imageUrl')->store('profiles', 'public');
                $data['imageUrl'] = $imagePath;
            }

            // Nettoyer les données pour la mise à jour du profil
            unset($data['mot_de_passe']);
            unset($data['roles']);
            unset($data['poste']);
            unset($data['departement']);
            unset($data['date_embauche']);
            unset($data['type_contrat']);

            // Mettre à jour l'utilisateur
            $user->update($data);

            return redirect()->route('user.profile')->with('success', 'Profil mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->route('user.profile')->with('error', 'Erreur lors de la mise à jour du profil: ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour le mot de passe de l'utilisateur connecté
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'new_password.required' => 'Le nouveau mot de passe est obligatoire.',
            'new_password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'new_password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        try {
            $user = $request->user();

            // Vérifier le mot de passe actuel
            if (!Hash::check($request->current_password, $user->mot_de_passe)) {
                return redirect()->route('user.profile')->with('error', 'Le mot de passe actuel est incorrect.');
            }

            // Mettre à jour le mot de passe
            $user->update([
                'mot_de_passe' => Hash::make($request->new_password)
            ]);

            return redirect()->route('user.profile')->with('success', 'Mot de passe modifié avec succès.');

        } catch (\Exception $e) {
            return redirect()->route('user.profile')->with('error', 'Erreur lors de la modification du mot de passe: ' . $e->getMessage());
        }
    }
}