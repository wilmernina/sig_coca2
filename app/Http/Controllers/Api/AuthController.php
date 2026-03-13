<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with('role')
            ->where('email', $credentials['email'])
            ->where('status', true)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'Credenciales incorrectas o usuario inactivo.',
            ], 422);
        }

        $plainTextToken = Str::random(80);

        $token = $user->apiTokens()->create([
            'token' => hash('sha256', $plainTextToken),
            'expires_at' => now()->addDays(7),
            'last_used_at' => now(),
        ]);

        LoginLog::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'logged_in_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Login correcto.',
            'token' => $plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->expires_at?->toIso8601String(),
            'user' => $this->userPayload($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->attributes->get('api_user');
        $user->loadMissing('role');

        return response()->json([
            'ok' => true,
            'user' => $this->userPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var \App\Models\ApiToken $token */
        $token = $request->attributes->get('api_token');

        if ($token) {
            $token->delete();
        }

        return response()->json([
            'ok' => true,
            'message' => 'Sesion cerrada.',
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var \App\Models\User|null $user */
        $user = $request->attributes->get('api_user');
        /** @var \App\Models\ApiToken|null $currentToken */
        $currentToken = $request->attributes->get('api_token');

        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'Usuario no autenticado.',
            ], 401);
        }

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'La contraseña actual no es correcta.',
            ], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        $user->apiTokens()
            ->when(
                $currentToken,
                fn ($query) => $query->whereKeyNot($currentToken->getKey())
            )
            ->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Contraseña actualizada correctamente. Se cerraron las demás sesiones.',
        ]);
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => (bool) $user->status,
            'role' => $user->role ? [
                'id' => $user->role->id,
                'name' => $user->role->name,
                'slug' => $user->role->slug,
            ] : null,
        ];
    }
}
