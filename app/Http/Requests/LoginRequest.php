<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/*
 * Valide le formulaire de connexion (champs remplis uniquement).
 * Les identifiants eux-mêmes sont vérifiés par Auth::attempt() dans le contrôleur.
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
