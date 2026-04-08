<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiAgenciaVirtualAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar autenticación básica
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Autenticación requerida',
                'error' => 'TOKEN_INVALID'
            ], 401);
        }

        // Verificar permisos específicos si es necesario
        // if (!Auth::user()->can('agencia-virtual.api')) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Permisos insuficientes',
        //         'error' => 'INSUFFICIENT_PERMISSIONS'
        //     ], 403);
        // }

        return $next($request);
    }
}