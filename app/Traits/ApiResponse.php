<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    /**
     * Respuesta exitosa.
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Operación realizada correctamente.',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Respuesta paginada.
     */
    protected function paginatedResponse(
        LengthAwarePaginator $paginator,
        mixed $data,
        string $message = 'Consulta realizada correctamente.',
        int $statusCode = 200
    ): JsonResponse {

        return response()->json([
            'success' => true,
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'has_next' => $paginator->hasMorePages(),
                'has_previous' => $paginator->currentPage() > 1,
            ]
        ], $statusCode);
    }

    /**
     * Respuesta de error.
     */
    protected function errorResponse(
        string $message = 'Ha ocurrido un error.',
        mixed $errors = null,
        int $statusCode = 400
    ): JsonResponse {

        return response()->json([
            'success' => false,
            'statusCode' => $statusCode,
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }

    /**
     * 201 Created
     */
    protected function createdResponse(
        mixed $data,
        string $message = 'Registro creado correctamente.'
    ): JsonResponse {

        return $this->successResponse(
            $data,
            $message,
            201
        );
    }

    /**
     * 204 No Content
     */
    protected function deletedResponse(
        string $message = 'Registro eliminado correctamente.'
    ): JsonResponse {

        return response()->json([
            'success' => true,
            'statusCode' => 204,
            'message' => $message,
        ], 204);
    }

    /**
     * 404
     */
    protected function notFoundResponse(
        string $message = 'Registro no encontrado.'
    ): JsonResponse {

        return $this->errorResponse(
            $message,
            null,
            404
        );
    }

    /**
     * 403
     */
    protected function forbiddenResponse(
        string $message = 'No tienes permisos para realizar esta acción.'
    ): JsonResponse {

        return $this->errorResponse(
            $message,
            null,
            403
        );
    }

    /**
     * 401
     */
    protected function unauthorizedResponse(
        string $message = 'No autenticado.'
    ): JsonResponse {

        return $this->errorResponse(
            $message,
            null,
            401
        );
    }

    /**
     * 422
     */
    protected function validationErrorResponse(
        mixed $errors,
        string $message = 'Los datos enviados no son válidos.'
    ): JsonResponse {

        return $this->errorResponse(
            $message,
            $errors,
            422
        );
    }

    /**
     * 500
     */
    protected function serverErrorResponse(
        string $message = 'Ha ocurrido un error interno.'
    ): JsonResponse {

        return $this->errorResponse(
            $message,
            null,
            500
        );
    }
}
