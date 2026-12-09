<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

/*
 * Gère "Mot de passe oublié".
 * Déroulement : l'utilisateur saisit son email -> reçoit un lien contenant un jeton (token)
 * -> choisit un nouveau mot de passe. Les jetons sont stockés (hachés) dans la table
 * "password_reset_tokens" et expirent au bout de 60 minutes.
 */
class PasswordResetController extends Controller
{
    // Étape 1 : affiche le formulaire où l'on saisit son email.
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    // Étape 2 : génère le jeton et envoie l'email contenant le lien de réinitialisation.
    public function sendLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        // Laravel crée le jeton, l'enregistre et envoie l'email (si l'adresse existe).
        // On ignore volontairement le résultat renvoyé.
        Password::sendResetLink($request->only('email'));

        // Même message que l'email existe ou non : on ne révèle pas quelles adresses
        // sont inscrites sur la plateforme (protection de la vie privée).
        return back()->with('status', 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d\'être envoyé.');
    }

    // Étape 3 : affiche le formulaire de nouveau mot de passe (ouvert depuis le lien de l'email).
    // Le jeton est dans l'URL (/reset-password/{token}) et l'email dans le paramètre ?email=...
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
        // Mêmes règles de mot de passe que pour l'inscription.
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()],
        ]);

        // Password::reset vérifie que le jeton est valide, non expiré et correspond à l'email.
        // Si c'est bon, elle exécute la fonction ci-dessous avec l'utilisateur concerné.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password'       => $password,         // haché automatiquement par le modèle
                    'remember_token' => Str::random(60),   // invalide les anciennes connexions "se souvenir de moi"
                ])->save();

                // Événement signalant que le mot de passe a changé (utile pour des journaux/alertes).
                event(new PasswordReset($user));
            }
        );

        // Succès : retour à la page de connexion avec un message.
        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Mot de passe modifié. Vous pouvez vous connecter.');
        }

        // Échec (jeton invalide ou expiré, email incorrect...) : on redemande.
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Ce lien est invalide ou a expiré. Refaites une demande.']);
    }
}
