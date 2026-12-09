<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/*
 * Valide le formulaire de connexion. On vérifie seulement que les champs sont remplis :
 * la vérification des identifiants eux-mêmes est faite par Auth::attempt() dans le contrôleur.
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // formulaire public
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
