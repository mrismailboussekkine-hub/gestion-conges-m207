<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'L\'identifiant est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Après 5 mots de passe faux, le compte attend une minute
        $essais = 'login:'.strtolower($data['login']);
        if (RateLimiter::tooManyAttempts($essais, 5)) {
            return response()->json([
                'message' => 'Trop d\'essais. Réessayez dans '.RateLimiter::availableIn($essais).' secondes.',
            ], 429);
        }

        $employee = Employee::where('login', $data['login'])->first();

        if (! $employee || ! Hash::check($data['password'], $employee->password)) {
            RateLimiter::hit($essais, 60);

            return response()->json([
                'message' => 'Identifiant ou mot de passe incorrect.',
            ], 401);
        }

        RateLimiter::clear($essais);
        $token = $employee->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'employee' => $employee->toApiProfile(),
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'employee' => $request->user()->toApiProfile(),
        ]);
    }
}
