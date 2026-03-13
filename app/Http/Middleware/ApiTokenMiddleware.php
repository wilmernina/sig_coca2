<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->bearerToken();

        if (!$header) {
            return response()->json([
                'ok' => false,
                'message' => 'Token no proporcionado.',
            ], 401);
        }

        $hashedToken = hash('sha256', $header);

        $token = ApiToken::with('user.role')
            ->where('token', $hashedToken)
            ->first();

        if (!$token || !$token->user || !$token->user->status) {
            return response()->json([
                'ok' => false,
                'message' => 'Token invalido.',
            ], 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            $token->delete();

            return response()->json([
                'ok' => false,
                'message' => 'Token expirado.',
            ], 401);
        }

        $token->forceFill([
            'last_used_at' => now(),
        ])->save();

        $request->attributes->set('api_token', $token);
        $request->attributes->set('api_user', $token->user);

        return $next($request);
    }
}
