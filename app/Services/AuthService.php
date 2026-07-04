<?php

namespace App\Services;

use App\Models\User;
use App\Core\Session;

class AuthService
{
    public function attemptLogin(string $email, string $password): bool
    {
        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        Session::set('user_id', $user['id']);
        Session::set('full_name', $user['full_name']);
        Session::set('role', $user['role_name']);

        return true;
    }

    public function logout(): void
    {
        Session::destroy();
    }
}