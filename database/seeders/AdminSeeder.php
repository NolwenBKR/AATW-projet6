<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/*
 * Crée (ou met à jour) le compte administrateur de départ.
 * Lancement : php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrNew : on récupère l'admin s'il existe déjà, sinon on prépare un nouvel
        // objet. Relancer le seeder ne crée donc pas de doublon.
        $admin = User::firstOrNew(['email' => 'admin@example.com']);

        // Affectation directe : 'role' et 'email_verified_at' ne sont pas dans $fillable.
        $admin->nom               = 'Administrateur';
        $admin->mot_de_passe      = 'ChangeMe#2026'; // haché automatiquement (cast 'hashed')
        $admin->role              = User::ROLE_ADMIN;
        $admin->email_verified_at = now();           // email déjà vérifié
        $admin->save();
    }
}
