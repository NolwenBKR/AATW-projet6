<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

/*
 * "Mot de passe oublié". Déroulement : saisie de l'email -> email avec un lien contenant
 * un jeton -> choix d'un nouveau mot de passe. Les jetons sont stockés (hachés) dans la table
 * "password_reset_tokens" et expirent au bout de 60 minutes.
 */
class PasswordResetController extends Controller
{
    // Étape 1 : formulaire de saisie de l'email.
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    // Étape 2 : crée le jeton et envoie l'email.
    public function sendLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        // Même message que l'email existe ou non : on ne révèle pas quelles adresses sont inscrites.
        return back()->with('status', 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d\'être envoyé.');
    }

    // Étape 3 : formulaire de nouveau mot de passe (page ouverte depuis le lien de l'email).
    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Étape 4 : enregistre le nouveau mot de passe.
    public function reset(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()],
        ]);

        // Password::reset vérifie que le jeton est valide, non expiré et lié à cet email,
        // puis exécute la fonction ci-dessous avec l'utilisateur concerné.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'mot_de_passe'   => $password,       // colonne du groupe, hachée par le modèle
                    'remember_token' => Str::random(60), // invalide les anciennes connexions "se souvenir de moi"
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Mot de passe modifié. Vous pouvez vous connecter.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Ce lien est invalide ou a expiré. Refaites une demande.']);
    }
}
