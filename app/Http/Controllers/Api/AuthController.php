<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:255',
        ]);

        $key = 'login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'message' => "Demasiados intentos. Intenta de nuevo en {$seconds} segundos.",
            ], 429);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 900);
            return response()->json(['message' => 'Credenciales inválidas.'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Cuenta desactivada.'], 403);
        }

        if (!$user->email_verified_at) {
            return response()->json(['message' => 'Correo no verificado.'], 403);
        }

        RateLimiter::clear($key);

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $deviceName = $request->device_name ?? $request->userAgent() ?? 'unknown';
        $abilities = $user->getAllPermissions()->pluck('name')->toArray();
        $token = $user->createToken($deviceName, $abilities)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'permissions' => $abilities,
                'employee' => $user->employee ? [
                    'id' => $user->employee->id,
                    'code' => $user->employee->code,
                    'full_name' => $user->employee->fullName,
                    'position' => $user->employee->position,
                    'department' => $user->employee->department,
                    'branch_id' => $user->employee->branch_id,
                    'schedule_id' => $user->employee->schedule_id,
                    'photo' => $user->employee->photo ? asset('storage/' . $user->employee->photo) : null,
                ] : null,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }

    public function logoutAllDevices(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Sesiones cerradas en todos los dispositivos.']);
    }

    public function user(Request $request): JsonResponse
    {
        $user = $request->user()->load(['employee.branch', 'employee.schedule', 'employee.attendances' => function ($q) {
            $q->whereDate('date', today())->latest()->first();
        }]);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
                'employee' => $user->employee,
            ],
        ]);
    }

    public function activeSessions(Request $request): JsonResponse
    {
        $sessions = $request->user()->tokens()
            ->where('id', '!=', $request->user()->currentAccessToken()->id)
            ->get(['id', 'name', 'created_at', 'last_used_at']);

        return response()->json(['sessions' => $sessions]);
    }
}