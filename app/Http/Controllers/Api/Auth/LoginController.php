<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Login\LoginRequest;
use App\Http\Resources\Auth\Login\LoginResource;
use App\Http\Resources\Auth\Register\TokenResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => [
                    'Неверный логин или пароль.'
                ],
            ]);
        }

        $user  = Auth::user();
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'user'  => new LoginResource($user),
            'token' => new TokenResource($token),
        ], 201);
    }


    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out']);
    }

}
