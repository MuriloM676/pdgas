<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditoriaLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        if (!$user->ativo) {
            throw ValidationException::withMessages([
                'email' => ['Usuário inativo.'],
            ]);
        }

        // Atualiza último acesso
        $user->update(['ultimo_acesso' => now()]);

        // Gera token
        $token = $user->createToken('auth_token')->plainTextToken;

        AuditoriaLog::registrar(
            'login',
            'auth',
            'Login realizado',
            $user->id,
            $user->orgao_id
        );

        return response()->json([
            'message' => 'Login realizado com sucesso',
            'user' => $user->load(['orgao', 'unidades', 'roles']),
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        AuditoriaLog::registrar(
            'logout',
            'auth',
            'Logout realizado'
        );

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso',
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load(['orgao', 'unidades', 'roles', 'permissions']),
        ]);
    }
}
