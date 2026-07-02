<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use App\Exceptions\BusinessException;

use Throwable;

class ApiExceptionHandler
{
    public static function render(Throwable $e)
    {
        /*
        |--------------------------------------------------------------------------
        | Error de validación
        |--------------------------------------------------------------------------
        */

        if ($e instanceof ValidationException) {

            return response()->json([
                'success' => false,
                'statusCode' => 422,
                'message' => 'Los datos enviados no son válidos.',
                'errors' => $e->errors(),
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | No autenticado
        |--------------------------------------------------------------------------
        */

        if ($e instanceof AuthenticationException) {

            return response()->json([
                'success' => false,
                'statusCode' => 401,
                'message' => 'No autenticado.',
                'errors' => null,
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Sin permisos
        |--------------------------------------------------------------------------
        */

        if ($e instanceof AuthorizationException) {

            return response()->json([
                'success' => false,
                'statusCode' => 403,
                'message' => 'No tienes permisos para realizar esta acción.',
                'errors' => null,
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Modelo no encontrado
        |--------------------------------------------------------------------------
        */

        if ($e instanceof ModelNotFoundException) {

            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'message' => 'Registro no encontrado.',
                'errors' => null,
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Ruta inexistente
        |--------------------------------------------------------------------------
        */

        if ($e instanceof NotFoundHttpException) {

            return response()->json([
                'success' => false,
                'statusCode' => 404,
                'message' => 'Recurso no encontrado.',
                'errors' => null,
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Método HTTP inválido
        |--------------------------------------------------------------------------
        */

        if ($e instanceof MethodNotAllowedHttpException) {

            return response()->json([
                'success' => false,
                'statusCode' => 405,
                'message' => 'Método HTTP no permitido.',
                'errors' => null,
            ], 405);
        }

        /*
        |--------------------------------------------------------------------------
        | Límite de peticiones
        |--------------------------------------------------------------------------
        */

        if ($e instanceof ThrottleRequestsException) {

            return response()->json([
                'success' => false,
                'statusCode' => 429,
                'message' => 'Demasiadas solicitudes. Intenta nuevamente más tarde.',
                'errors' => null,
            ], 429);
        }

        /*
        |--------------------------------------------------------------------------
        | Error inesperado
        |--------------------------------------------------------------------------
        */
        
        if ($e instanceof BusinessException) {

            return response()->json([
                'success' => false,
                'statusCode' => $e->getStatusCode(),
                'message' => $e->getMessage(),
                'errors' => null,
            ], $e->getStatusCode());
        }

        return response()->json([
            'success' => false,
            'statusCode' => 500,
            'message' => config('app.debug')
                ? $e->getMessage()
                : 'Ha ocurrido un error interno.',
            'errors' => config('app.debug')
                ? [
                    'exception' => class_basename($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
                : null,
        ], 500);
    }
}
