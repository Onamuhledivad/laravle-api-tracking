<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    //Admin autenticado
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        //test admin
        Route::get('/admin/home', function () {
            return 'Solo admin';
        });
        //agregar nuevo usuarios
        Route::post('/users', [UserController::class, 'store']);
        //actualizar usuarios
        Route::put('/users/{user}', [UserController::class, 'update']);
        //obtener usuario token
        Route::get('/user', [AuthController::class, 'user']);
        //lista de usuarios
        Route::get('/users', [UserController::class, 'index']);
        //Eliminar usuario
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        //Restaurar usuario eliminado
        Route::patch('/users/{id}/restore', [UserController::class, 'restore']);
        //Activar/Desactivar usuario
        Route::patch(
            '/users/{user}/status',
            [UserController::class, 'changeStatus']
        );
        //Salir
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    //Supervisor
    Route::middleware(['auth:sanctum', 'role:admin,supervisor'])->group(function () {
        Route::get('/v1/reports', function () {
            return 'reportes';
        });
    });

    //Repartidor
    Route::middleware(['auth:sanctum', 'role:delivery'])->group(function () {
        Route::get('/v1/deliveries', function () {
            return 'entregas';
        });
    });
});
