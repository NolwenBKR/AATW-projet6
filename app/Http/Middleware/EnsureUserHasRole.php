<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
 * Middleware = "vigile" placé devant une route. Celui-ci ne laisse passer que les
 * utilisateurs ayant un des rôles autorisés.
 *
 * Utilisation (alias 'role' défini dans bootstrap/app.php) :
 *   Route::middleware('role:admin')        => seulement les admins
 *   Route::middleware('role:admin,user')   => admins ET utilisateurs
 */
class EnsureUserHasRole
{
    // ...$roles récupère tous les rôles passés après "role:" (ex. ['admin']).
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Refus (erreur 403) si personne n'est connecté OU si le rôle n'est pas dans la liste.
        // Le "true" de in_array force une comparaison stricte.
        if (! $request->user() || ! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Accès refusé.');
        }

        // Tout est bon : on laisse la requête continuer vers la route demandée.
        return $next($request);
    }
}
