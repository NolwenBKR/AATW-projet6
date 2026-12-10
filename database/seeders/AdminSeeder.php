<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Crée (ou met à jour) le compte administrateur à partir des variables d'environnement.
     * Lancement : php artisan db:seed --class=AdminSeeder
     */
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            throw new RuntimeException(
                'La variable ADMIN_PASSWORD est absente ou vide dans .env. Aucun mot de passe par défaut n\'est défini.'
            );
        }

        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $nom = env('ADMIN_NAME', 'Administrateur');

        $admin = User::firstOrNew(['email' => $email]);

        $admin->nom = $nom;
        $admin->mot_de_passe = $password; // haché automatiquement par le cast 'hashed' du modèle User
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = $admin->email_verified_at ?? now();
        $admin->save();
    }
}