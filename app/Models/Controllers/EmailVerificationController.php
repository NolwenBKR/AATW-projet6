<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

/*
 * Gère la vérification de l'adresse email.
 * Déroulement : inscription -> email avec lien signé -> clic sur le lien -> email vérifié.
 */
class EmailVerificationController extends Controller
{
    // Page "Vérifiez votre email" : affichée tant que l'email n'est pas vérifié.
    public function notice(Request $request)
    {
        // Si l'email est déjà vérifié, inutile de rester ici : direction le tableau de bord.
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('dashboard')
            : view('auth.verify-email');
    }

    // Appelée quand l'utilisateur clique sur le lien reçu par email
    // (URL du type /email/verify/{id}/{hash}).
    // EmailVerificationRequest contrôle que le lien est authentique et appartient bien
    // à l'utilisateur connecté ; la signature de l'URL est vérifiée par le middleware 'signed' (voir routes).
    public function verify(EmailVerificationRequest $request)
    {
        // fulfill() enregistre la date dans la colonne email_verified_at.
        $request->fulfill();

        return redirect()->route('dashboard')->with('status', 'Votre adresse email a été vérifiée.');
    }

    // Renvoie un nouvel email de vérification (bouton "Renvoyer l'email").
    public function resend(Request $request)
    {
        // Déjà vérifié : rien à renvoyer.
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        // back() revient sur la page précédente ; "status" est affiché dans la vue.
        return back()->with('status', 'Un nouveau lien de vérification vient d\'être envoyé.');
    }
}
