<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use JetBrains\PhpStorm\NoReturn;

class AuthController
{
    public function register(string $method): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
        }

        if ($method === 'POST') {
            $firstName = trim($_POST['firstName'] ?? $_POST['first_name'] ?? '');
            $lastName = trim($_POST['lastName'] ?? $_POST['last_name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $mobile = trim($_POST['mobile'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$firstName || !$lastName || !$email || !$mobile || !$password) {
                $error = 'All fields required.';
                require __DIR__ . '/../Views/register.php';
                return;
            }

            if (User::findByEmail($email)) {
                $error = 'User already exists!';
                require __DIR__ . '/../Views/register.php';
                return;
            }

            $user = new User($firstName, $lastName, $email, $mobile, password_hash($password, PASSWORD_DEFAULT));
            $user->save();

            $_SESSION['user'] = $user->toArray();
            header('Location: /dashboard');
            exit;
        }
        require __DIR__ . '/../Views/register.php';
    }

    public function login(string $method): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
        }

        if ($method === 'POST') {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            if (!$email || !$password) {
                $error = 'Please provide email and password.';
                require __DIR__ . '/../Views/login.php';
                return;
            }

            $user = User::findByEmail($email);
            if ($user && password_verify($password, $user->password)) {
                $_SESSION['user'] = $user->toArray();
                header('Location: /dashboard');
                exit;
            }
            $error = 'Invalid credentials.';
            require __DIR__ . '/../Views/login.php';
            return;
        }
        require __DIR__ . '/../Views/login.php';
    }

    #[NoReturn]
    public function logout(): void
    {
        unset($_SESSION['user']);
        header('Location: /login');
        exit;
    }
}