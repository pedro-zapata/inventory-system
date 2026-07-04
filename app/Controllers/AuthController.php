<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showLoginForm(): void
    {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Por favor completa todos los campos.';
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }

        if ($this->authService->attemptLogin($email, $password)) {
            header('Location: /inventory-system/public/dashboard.php');
            exit;
        }

        $error = 'Correo o contraseña incorrectos.';
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void
    {
        $this->authService->logout();
        header('Location: /inventory-system/public/index.php');
        exit;
    }
}