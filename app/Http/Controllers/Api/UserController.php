<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\ListUsersRequest;
use App\Http\Requests\UpdateUserStatusRequest;

use App\Http\Controllers\ApiController;

//Model
use App\Models\User;

class UserController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        ListUsersRequest $request,
        UserService $userService
    ) {
        $users = $userService->list(
            $request->validated()
        );

        return $this->paginatedResponse(
            $users,
            UserResource::collection($users),
            'Listado de usuarios.'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request, UserService $userService)
    {
        $user = $userService->store(
            $request->validated()
        );

        return $this->successResponse(
            new UserResource($user),
            'Usuario registrado correctamente.',
            201
        );
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateUserRequest $request,
        User $user,
        UserService $userService
    ) {
        $user = $userService->update(
            $user,
            $request->validated()
        );

        return $this->successResponse(
            new UserResource($user),
            'Usuario actualizado correctamente.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        User $user,
        UserService $userService
    ) {
        if (auth()->id() === $user->id) {
            return $this->errorResponse(
                'No puedes eliminar tu propio usuario.',
                null,
                409
            );
        }

        $userService->delete($user, auth()->id());

        return $this->successResponse(
            null,
            'Usuario eliminado correctamente.'
        );
    }
    /**
     * Restaurar usuario eliminado
     */
    public function restore(int $id): User
    {
        $user = User::withTrashed()->findOrFail($id);

        if (!$user->trashed()) {
            abort(409, 'El usuario ya se encuentra activo.');
        }

        $user->restore();

        return $user->fresh();
    }
    /**
     * Actualizar usuario Activo/Inactivo
     */
    public function changeStatus(
        UpdateUserStatusRequest $request,
        User $user,
        UserService $userService
    ) {
        // Evitar que un administrador se desactive a sí mismo
        if (
            auth()->id() === $user->id &&
            !$request->boolean('is_active')
        ) {
            return $this->errorResponse(
                'No puedes desactivar tu propio usuario.',
                null,
                409
            );
        }

        $user = $userService->changeStatus(
            $user,
            $request->boolean('is_active')
        );

        return $this->successResponse(
            new UserResource($user),
            $request->boolean('is_active')
                ? 'Usuario activado correctamente.'
                : 'Usuario desactivado correctamente.'
        );
    }
}
