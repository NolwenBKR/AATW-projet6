<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Migration COMPLÉMENTAIRE : elle ne recrée pas la table "users" (déjà créée par la
 * migration de la personne chargée de la base de données), elle ajoute seulement
 * deux colonnes pour gérer les rôles et l'activation des comptes.
 */
return new class extends Migration
{
    // Exécutée par "php artisan migrate"
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rôle de l'utilisateur : 'user' (par défaut) ou 'admin'.
            // ->index() accélère les recherches du type "tous les admins".
            $table->string('role', 20)->default('user')->after('password')->index();

            // Permet de désactiver un compte sans le supprimer (true = actif).
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    // Exécutée par "php artisan migrate:rollback" : annule exactement ce que fait up().
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
