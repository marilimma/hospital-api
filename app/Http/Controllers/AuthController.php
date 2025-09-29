<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Cadastro
    public function register(Request $request)
    {
        $request->validate([
             'nome' => 'required|string',
            'email' => 'required|string|email|unique:usuarios,email', // já está correto
            'senha' => 'required|string|min:6',
    'cep' => 'nullable|string',
    'logradouro' => 'nullable|string',
    'numero' => 'nullable|string',
    'cidade' => 'nullable|string',
    'estado' => 'nullable|string',
        ]);

        $user = Usuario::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'password' => Hash::make($request->senha),
            'cep' => $request->cep,
            'logradouro' => $request->logradouro,
            'numero' => $request->numero,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
       if (!Auth::attempt(['email' => $request->email, 'password' => $request->senha])) {
    return response()->json(['error' => 'Credenciais inválidas'], 401);
}


        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }

    // Perfil do usuário logado
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logout realizado com sucesso']);
    }
}
