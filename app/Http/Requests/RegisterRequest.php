<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/*
 * Valide le formulaire d'inscription AVANT d'entrer dans le contrôleur.
 * Si une règle échoue, Laravel renvoie l'utilisateur au formulaire avec les erreurs.
 *
 * Remarque : le champ du formulaire s'appelle "password" (nom imposé par la règle
 * 'confirmed' et par Laravel) ; il est enregistré dans la colonne "mot_de_passe".
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // formulaire public
    }

    public function rules(): array
    {
        return [
            'nom'      => ['required', 'string', 'max:100'],
            // unique:utilisateur,email => l'email ne doit pas déjà exister dans la table "utilisateur"
            'email'    => ['required', 'email:rfc', 'max:150', 'unique:utilisateur,email'],
            // Minimum 8 caractères avec lettres, majuscules/minuscules et chiffres.
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ];
    }
}
