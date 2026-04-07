<?php
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CritiqueController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$router = new Router();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->add('GET',  '/',                  [CritiqueController::class, 'index']);
$router->add('GET',  '/critique',          [CritiqueController::class, 'show']);
$router->add('GET',  '/login',             [AuthController::class, 'login']);
$router->add('POST', '/login',             [AuthController::class, 'login']);
$router->add('GET',  '/register',          [AuthController::class, 'register']);
$router->add('POST', '/register',          [AuthController::class, 'register']);
$router->add('GET',  '/logout',            [AuthController::class, 'logout']);
$router->add('GET',  '/dashboard',         [CritiqueController::class, 'dashboard']);
$router->add('GET',  '/profile',           [CritiqueController::class, 'dashboard']);
$router->add('GET',  '/create',            [CritiqueController::class, 'create']);
$router->add('POST', '/create',            [CritiqueController::class, 'create']);
$router->add('GET',  '/edit',              [CritiqueController::class, 'edit']);
$router->add('POST', '/edit',              [CritiqueController::class, 'edit']);
$router->add('GET',  '/delete',            [CritiqueController::class, 'delete']);
$router->add('POST', '/like',              [CritiqueController::class, 'like']);
$router->add('GET',  '/admin',             [AdminController::class, 'index']);
$router->add('GET',  '/admin/epingle',     [AdminController::class, 'epingle']);
$router->add('GET',  '/admin/delete-user', [AdminController::class, 'deleteUser']);
$router->add('POST', '/admin/role',        [AdminController::class, 'updateRole']);

$router->dispatch($method, $uri);
