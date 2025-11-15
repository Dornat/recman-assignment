<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\DashboardController;

class Router
{
    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        // Simple routing for the demo
        if ($path === '/register') {
            (new AuthController())->register($method);
        } elseif ($path === '/login') {
            (new AuthController())->login($method);
        } elseif ($path === '/logout') {
            (new AuthController())->logout();
        } elseif ($path === '/dashboard') {
            (new DashboardController())->index();
        } else {
            header('Location: /login');
            exit;
        }
    }
}