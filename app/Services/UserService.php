<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Exceptions\BusinessException;

class UserService
{
    /**
     * Crear un nuevo usuario.
     */
    public function store(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        $data['is_active'] = $data['is_active'] ?? true;

        return User::create($data);
    }

    /**
     * Actualizar usuario.
    */
    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->fresh();
    }

    /**
     * Lista de usuarios
    */
    public function list(array $filters): LengthAwarePaginator
    {
        $query = User::query();

        // Soft Deletes
        switch ($filters['deleted'] ?? null) {

            case 'with':
                $query->withTrashed();
                break;

            case 'only':
                $query->onlyTrashed();
                break;

            default:
                break;
        }


        /*
     |--------------------------------------
     | Buscar
     |--------------------------------------
     */

        if (!empty($filters['search'])) {

            $query->where(function ($q) use ($filters) {

                $q->where('name', 'like', "%{$filters['search']}%")
                    ->orWhere('email', 'like', "%{$filters['search']}%")
                    ->orWhere('username', 'like', "%{$filters['search']}%");
            });
        }

        /*
     |--------------------------------------
     | Rol
     |--------------------------------------
     */

        if (!empty($filters['role'])) {

            $query->where('role', $filters['role']);
        }

        /*
     |--------------------------------------
     | Estado
     |--------------------------------------
     */

        if (isset($filters['is_active'])) {

            $query->where('is_active', $filters['is_active']);
        }

        /*
     |--------------------------------------
     | Ordenamiento
     |--------------------------------------
     */

        $sort = $filters['sort'] ?? 'id';

        $direction = $filters['direction'] ?? 'desc';

        $query->orderBy($sort, $direction);

        /*
     |--------------------------------------
     | Paginación
     |--------------------------------------
     */

        return $query->paginate(
            $filters['per_page'] ?? 10
        );
    }
    /**
     * Eliminar un usuario(ocultar).
     */

    public function delete(User $user, ?int $deletedBy = null): void
    {
        $user->deleted_by = $deletedBy;
        $user->save();

        $user->delete();
    }

    /**
     * Restaura un usuario eliminado (Soft Delete).
     *
     * @param int $id
     * @return User
     *
     * @throws ModelNotFoundException
     */
    public function restore(int $id): User
    {
        $user = User::withTrashed()->findOrFail($id);

        if (!$user->trashed()) {
            throw new BusinessException(
                'El usuario ya se encuentra activo.',
                409
            );
        }

        $user->restore();

        $user->deleted_by = null;
        $user->save();

        return $user->fresh();
    }


    /**
     * Activar o desactivar un usuario.
     */
    public function changeStatus(User $user, bool $status): User
    {
        $user->update([
            'is_active' => $status,
        ]);

        return $user->fresh();
    }
}
