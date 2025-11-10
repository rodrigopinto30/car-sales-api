<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RouteServiceProvider extends ServiceProvider
{

    public function boot(): void
    {
        // Limiter para la ruta /register (5 peticiones por minuto)
        RateLimiter::for('5,1', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Limiter para la ruta /login (Mas estricto para fuerza bruta)
        RateLimiter::for('login', function (Request $request) {
            // Límite de 5 intentos por minuto, por IP o email.
            return Limit::perMinute(5)->by($request->email ?: $request->ip())
                // Respuesta personalizada al exceder el limite (429 Too Many Requests)
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'error' => 'Too many login attempts. Please try again in 60 seconds.',
                    ], Response::HTTP_TOO_MANY_REQUESTS, $headers);
                });
        });

        // Mantenemos la configuración API por defecto (si existe)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
