<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
 * Utilisateur de la plateforme. Ce modèle est ALIGNÉ sur la table "utilisateur" du groupe
 * (et non sur la table Laravel "users") car qr_codes.id_user en dépend.
 *
 * Colonnes utilisées : id_user, nom, email, mot_de_passe, role
 * + email_verified_at et remember_token (ajoutées si besoin par la migration de ce dossier).
 *
 * Pour les autres tâches : Auth::id() et Auth::user()->id_user donnent l'identifiant,
 * Auth::user()->role donne 'ADMIN' ou 'UTILISATEUR'.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    // Nom de la table et de la clé primaire (différents des valeurs par défaut de Laravel).
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_user';

    // La table n'a pas de colonnes created_at / updated_at.
    // Si elle les a, passer cette valeur à true.
    public $timestamps = false;

    // Valeurs possibles de la colonne "role" (en MAJUSCULES, comme dans la base).
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_USER  = 'UTILISATEUR';

    // Champs modifiables en masse. 'role' est ABSENT : sinon un pirate pourrait envoyer
    // role=ADMIN depuis un formulaire et se donner les droits administrateur.
    protected $fillable = ['nom', 'email', 'mot_de_passe'];

    // Champs jamais exposés quand l'utilisateur est converti en JSON/tableau.
    protected $hidden = ['mot_de_passe', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mot_de_passe'      => 'hashed', // hache automatiquement (ne re-hache pas un hash existant)
        ];
    }

    // Laravel cherche par défaut une colonne "password". On lui indique la nôtre :
    // la valeur du mot de passe haché, et le nom de la colonne (utilisé pour re-hacher si besoin).
    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe';
    }

    // Raccourci pratique : if (auth()->user()->isAdmin()) { ... }
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }
}
