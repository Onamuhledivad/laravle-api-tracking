<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

//Model
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
//Service
use App\Services\AuthService;

use App\Http\Controllers\ApiController;

class AuthController extends ApiController
{

    //Login
    public function login(LoginRequest $request, AuthService $authService)
    {
        $key = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $this->errorResponse(
                'Demasiados intentos. Intenta más tarde.',
                null,
                429
            );
        }

        RateLimiter::hit($key, 60);

        $user = $authService->authenticate(
            $request->login,
            $request->password,
            $request->ip()
        );

        if (!$user) {
            return $this->errorResponse(
                'Credenciales incorrectas.',
                null,
                401
            );
        }

        if (!$user->is_active) {
            return $this->errorResponse(
                'Usuario desactivado.',
                null,
                403
            );
        }

        RateLimiter::clear($key);

        $token = $user->createToken('EntregaApp')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user' => new UserResource($user)
        ], 'Inicio de sesión exitoso.');
    }


    //Autenticado
    public function user(Request $request)
    {
        return $this->successResponse(

            new UserResource($request->user()),

            'Usuario autenticado.'

        );
    }




    //Logout 
    public function logout(Request $request)
    {
        $request->user()
            ->currentAccessToken()
            ->delete();

        return $this->successResponse(
            null,
            'Sesión cerrada correctamente.'
        );
    }
}
