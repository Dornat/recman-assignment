<?php
declare(strict_types=1);

namespace App\Controllers;

class DashboardController
{
    public function index(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        $user = $_SESSION['user'];
        require __DIR__ . '/../Views/dashboard.php';
    }
}