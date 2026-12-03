<?php
declare(strict_types=1);
require dirname(__DIR__) . '/bootstrap.php';
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\CatalogController;
use App\Controllers\ErrorController;
$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/catalog', [CatalogController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/missing', [ErrorController::class, 'notFound']);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
