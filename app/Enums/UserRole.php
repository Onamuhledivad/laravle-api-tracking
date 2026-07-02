<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case DELIVERY = 'delivery';
    case SUPERVISOR = 'supervisor';

    /**
     * Lista de valores válidos.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Etiqueta amigable.
     */
    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrador',
            self::DELIVERY => 'Repartidor',
            self::SUPERVISOR => 'Supervisor',
        };
    }
}
