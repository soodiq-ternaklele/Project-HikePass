<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi API HikePass
 * ----------------------------------------
 * Middleware ini memeriksa header:
 *
 *   Authorization: Bearer <token>
 *
 * - Tanpa token          -> 401 Unauthenticated.
 * - Token tidak valid    -> 401 Token is invalid.
 * - Token valid          -> request diteruskan ke controller.
 */
class JwtMiddleware
{
    public function __construct(private readonly JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        try {
            $payload = $this->jwt->decode($token);
        } catch (\Throwable) {
            return response()->json([
                'message' => 'Token is invalid.',
            ], 401);
        }

        $user = User::find($payload['sub'] ?? null);

        if (! $user) {
            return response()->json([
                'message' => 'Token is invalid.',
            ], 401);
        }

        // Supaya $request->user() tersedia di controller.
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
