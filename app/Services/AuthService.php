<?php

namespace App\Services;

use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function authenticate(string $login, string $password, string $ip)
    {
        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->first();

        $success = $user && Hash::check($password, $user->password);

        LoginLog::create([
            'user_id' => $user?->id,
            'login' =>  $login,
            'ip' => $ip,
            'success' => $success,
        ]);

        if (!$success) {
            return null;
        }

        return $user;
    }
}
