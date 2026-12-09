<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
 * Gère l'inscription, la connexion et la déconnexion.
 */
class AuthController extends Controller
{
    // Affiche le formulaire d'inscription (resources/views/auth/register.blade.php)
    public function showRegister() { return view('auth.register'); }

    // Affiche le formulaire de connexion (resources/views/auth/login.blade.php)
    public function showLogin()    { return view('auth.login'); }

    // Traite le formulaire d'inscription.
    // RegisterRequest valide les champs avant l'exécution de cette méthode.
    public function register(RegisterRequest $request)
    {
        // validated() ne contient que les champs validés (name, email, password).
        // Le mot de passe est haché automatiquement par le modèle User.
        $user = User::create($request->validated());

        // Cet événement déclenche l'envoi de l'email de vérification (géré par Laravel).
        event(new Registered($user));

        // On connecte directement l'utilisateur après l'inscription...
        Auth::login($user);

        // ...et on change l'identifiant de session par sécurité (anti "fixation de session").
        $request->session()->regenerate();

        // Il doit maintenant vérifier son email : on l'envoie sur la page d'information.
        return redirect()->route('verification.notice');
    }

    // Traite le formulaire de connexion.
    public function login(LoginRequest $request)
    {
        // On ne prend que l'email et le mot de passe saisis.
        $credentials = $request->only('email', 'password');

        // Auth::attempt compare l'email et le mot de passe (haché) avec la base.
        // "+ ['is_active' => true]" ajoute une condition : un compte désactivé est refusé.
        // Le 2e paramètre active "Se souvenir de moi" si la case est cochée.
        if (Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            // Nouvel identifiant de session après connexion (sécurité).
            $request->session()->regenerate();

            // intended() renvoie vers la page que l'utilisateur voulait visiter avant
            // d'être redirigé vers /login ; par défaut, vers le tableau de bord.
            return redirect()->intended(route('dashboard'));
        }

        // Échec : retour au formulaire avec un message d'erreur.
        // Le message est volontairement vague (on ne dit pas si c'est l'email ou le mot de passe
        // qui est faux) pour ne pas aider un attaquant. onlyInput garde l'email saisi, jamais le mot de passe.
        return back()
            ->withErrors(['email' => 'Identifiants incorrects ou compte désactivé.'])
            ->onlyInput('email');
    }

    // Déconnexion (appelée en POST depuis un formulaire avec @csrf).
    public function logout(Request $request)
    {
        Auth::logout();                          // déconnecte l'utilisateur
        $request->session()->invalidate();       // détruit la session actuelle
        $request->session()->regenerateToken();  // nouveau jeton CSRF

        return redirect()->route('login');
    }
}
