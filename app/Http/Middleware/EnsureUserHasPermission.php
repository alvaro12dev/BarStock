<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = $request->user();
        $allowed = collect(explode('|', $permissions))
            ->contains(fn (string $permission) => $user instanceof User && $user->hasPermission($permission));

        abort_unless($allowed, 403, 'No tienes permiso para acceder a esta sección.');

        return $next($request);
    }
}
