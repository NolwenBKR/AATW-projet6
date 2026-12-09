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
        // objet. Ainsi, relancer le seeder ne crée pas de doublon.
        $admin = User::firstOrNew(['email' => 'admin@example.com']);

        // forceFill est nécessaire car 'role', 'is_active' et 'email_verified_at'
        // ne sont pas dans $fillable du modèle (protection contre le mass assignment).
        $admin->forceFill([
            'name'              => 'Administrateur',
            'password'          => 'ChangeMe#2026', // sera haché automatiquement (cast 'hashed')
            'role'              => User::ROLE_ADMIN,
            'is_active'         => true,
            'email_verified_at' => now(), // email considéré comme vérifié, sinon l'admin serait bloqué
        ])->save();
    }
}
