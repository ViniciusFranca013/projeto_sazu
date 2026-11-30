<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário está autenticado e é administrador
        if (!$request->user() || $request->user()->usertype !== 'admin') {
            abort(403, 'Você não tem autorização para acessar esta página.');
        }

        return $next($request);
    }
}