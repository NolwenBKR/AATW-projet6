<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Prépare la table "utilisateur" (créée par la personne chargée de la base de données)
 * pour l'authentification. Cette migration N'AJOUTE QUE ce qui manque : chaque ajout est
 * protégé par un test "existe déjà ?", on peut donc la lancer sans risque de doublon.
 *
 * IMPORTANT : sa date (2026_12_10) doit être POSTÉRIEURE à celle de la migration qui crée
 * la table "utilisateur", sinon elle s'exécuterait avant. Sinon, renommer ce fichier.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('utilisateur', function (Blueprint $table) {
            // Date de vérification de l'email (NULL = pas encore vérifié).
            if (! Schema::hasColumn('utilisateur', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }

            // Jeton de la case "Se souvenir de moi".
            if (! Schema::hasColumn('utilisateur', 'remember_token')) {
                $table->rememberToken();
            }
        });

        // Jetons du "mot de passe oublié" (déjà créée par la migration Laravel de base).
        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        // Sessions (SESSION_DRIVER=database dans le .env).
        if (! Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    // Volontairement vide : on ne sait pas si les colonnes existaient avant cette migration,
    // les supprimer pourrait détruire le travail de quelqu'un d'autre.
    public function down(): void
    {
        //
    }
};
