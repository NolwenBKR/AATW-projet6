<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/*
 * Valide les données du formulaire d'inscription AVANT d'entrer dans le contrôleur.
 * Si une règle échoue, Laravel renvoie automatiquement l'utilisateur au formulaire
 * avec les messages d'erreur ($errors dans la vue).
 */
class RegisterRequest extends FormRequest
{
    // Qui a le droit d'envoyer ce formulaire ? Tout le monde (c'est une inscription).
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Nom obligatoire, texte, 255 caractères maximum.
            'name'     => ['required', 'string', 'max:255'],

            // Email obligatoire, format valide, unique dans la table users.
            'email'    => ['required', 'email:rfc', 'max:255', 'unique:users,email'],

            // Mot de passe : obligatoire, doit être répété dans le champ "password_confirmation"
            // (règle 'confirmed'), minimum 8 caractères avec lettres, majuscules/minuscules et chiffres.
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ];
    }
}
