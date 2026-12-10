<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
 * Middleware = "vigile" placé devant une route : ne laisse passer que les utilisateurs
 * ayant un des rôles autorisés. Les rôles s'écrivent comme dans la base, en MAJUSCULES.
 *
 * Utilisation (alias 'role' défini dans bootstrap/app.php) :
 *   Route::middleware('role:ADMIN')               => seulement les administrateurs
 *   Route::middleware('role:ADMIN,UTILISATEUR')   => administrateurs ET utilisateurs
 */
class EnsureUserHasRole
{
    // ...$roles récupère tous les rôles passés après "role:" (ex. ['ADMIN']).
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Refus (403) si personne n'est connecté OU si le rôle n'est pas dans la liste.
        if (! $request->user() || ! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Accès refusé.');
        }

        return $next($request);
    }
}
