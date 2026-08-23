<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sesion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/login — Iniciar sesión con email y contraseña.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = validator($request->all(), [
            'id_business' => 'required|exists:businesses,id',
            'email'       => 'required|email',
            'password'    => 'required|string',
            'dispositivo_uuid' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('id_business', $request->id_business)
                    ->where('email', $request->email)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas para la empresa especificada'
            ], 401);
        }

        if (!$user->es_activo) {
            return response()->json([
                'success' => false,
                'message' => 'El usuario se encuentra inactivo'
            ], 403);
        }

        $token = Str::random(80);
        $sesion = Sesion::create([
            'id_usuario'       => $user->id,
            'token'            => hash('sha256', $token),
            'ip'               => $request->ip(),
            'navegador'        => $request->userAgent(),
            'sistema_operativo'=> $request->header('Sec-Ch-Ua-Platform', 'Desconocido'),
            'fecha_inicio'     => now(),
            'fecha_expiracion' => now()->addDays(30),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso',
            'data'    => [
                'token'   => $token,
                'usuario' => $user->load('business', 'sucursal', 'roles.permisos'),
            ]
        ]);
    }

    /**
     * POST /api/v1/auth/login-pin — Iniciar sesión rápido con PIN de cajero/mesero.
     */
    public function loginPin(Request $request): JsonResponse
    {
        $validator = validator($request->all(), [
            'id_business' => 'required|exists:businesses,id',
            'pin'         => 'required|string|min:4|max:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $users = User::where('id_business', $request->id_business)
                     ->where('es_activo', true)
                     ->whereNotNull('pin_acceso')
                     ->get();

        $authenticatedUser = null;
        foreach ($users as $user) {
            if (Hash::check($request->pin, $user->pin_acceso)) {
                $authenticatedUser = $user;
                break;
            }
        }

        if (!$authenticatedUser) {
            return response()->json([
                'success' => false,
                'message' => 'PIN de acceso incorrecto'
            ], 401);
        }

        $token = Str::random(80);
        Sesion::create([
            'id_usuario'       => $authenticatedUser->id,
            'token'            => hash('sha256', $token),
            'ip'               => $request->ip(),
            'fecha_inicio'     => now(),
            'fecha_expiracion' => now()->addHours(12),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Autenticación con PIN exitosa',
            'data'    => [
                'token'   => $token,
                'usuario' => $authenticatedUser->load('business', 'sucursal', 'roles.permisos'),
            ]
        ]);
    }

    /**
     * GET /api/v1/auth/me — Obtener usuario autenticado actual.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        return response()->json([
            'success' => true,
            'data'    => $user->load('business', 'sucursal', 'roles.permisos')
        ]);
    }

    /**
     * POST /api/v1/auth/logout — Cerrar sesión activa.
     */
    public function logout(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada exitosamente'
        ]);
    }
}
