<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
//Uso de paginacion 
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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
     * Paginacion de registros.
     */
    protected function paginatedResponse(
        LengthAwarePaginator $paginator,
        mixed $data,
        string $message = 'Consulta realizada correctamente.',
        int $statusCode = 200
    ) {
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
            ],
        ], $statusCode);
    }
}
