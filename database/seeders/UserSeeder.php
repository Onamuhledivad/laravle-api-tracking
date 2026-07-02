<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use App\Enums\UserRole;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Demo',
                'username' => 'admin01',
                'email' => 'admin@tracking.com',
                'password' => Hash::make('Admin123*'),
                'role' => UserRole::ADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Repartidor Demo',
                'username' => 'delivery01',
                'email' => 'delivery@tracking.com',
                'password' => Hash::make('Delivery123*'),
                'role' => UserRole::DELIVERY,
                'is_active' => true,
            ],
            [
                'name' => 'Supervisor Demo',
                'username' => 'supervisor01',
                'email' => 'supervisor@tracking.com',
                'password' => Hash::make('Supervisor123*'),
                'role' => UserRole::SUPERVISOR,
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
