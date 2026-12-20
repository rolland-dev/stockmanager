<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Site;

class VerifierPermission
{
    /**
     * Vérifie que l'utilisateur possède la permission demandée.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {

        // Vérifier que l'utilisateur est connecté
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Vous devez être connecté.',
            ], 401);
        }

        // Récupérer le site indiqué dans la route
        $site = $request->route('site');

        $siteId = $site instanceof Site
            ? $site->id
            : ($site !== null ? (int) $site : null);

        // Vérifier si l'utilisateur est administrateur global
        $administrateurGlobal = $user->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Vérifier que l'utilisateur a accès au site
        if ($siteId !== null && !$administrateurGlobal) {
            $accesAutorise = $user->sites()
                ->where('sites.id', $siteId)
                ->exists();

            if (!$accesAutorise) {
                return response()->json([
                    'message' => 'Vous n’avez pas accès à ce site.',
                ], 403);
            }
        }

        // Vérifier la permission
        if (!$user->possedePermission($permission, $siteId)) {
            return response()->json([
                'message' => 'Vous n’avez pas la permission nécessaire.',
            ], 403);
        }

        // Autoriser la poursuite de la requête
        return $next($request);
    }
}