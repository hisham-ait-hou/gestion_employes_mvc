<?php

require_once __DIR__ . '/../middleware/RequestMiddleware.php';

$controllers = [
    'employe' => [
        'file' => __DIR__ . '/../controllers/EmployeController.php',
        'class' => 'EmployeController',
    ],
    'vehicule' => [
        'file' => __DIR__ . '/../controllers/VehiculeController.php',
        'class' => 'VehiculeController',
    ],
];

$middleware = new RequestMiddleware();

try {
    $request = $middleware->handle($_GET);
} catch (InvalidArgumentException $e) {
    http_response_code(404);
    echo '<h1>Requete invalide</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    exit;
}

$controllerName = $request['controller'];
$action = $request['action'];
$controllerFile = $controllers[$controllerName]['file'];
$controllerClass = $controllers[$controllerName]['class'];

require_once $controllerFile;

$controller = new $controllerClass();

if (in_array($action, ['edit', 'delete'], true)) {
    $controller->$action($request['id']);
    exit;
}

$controller->$action();
