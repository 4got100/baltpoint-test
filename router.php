<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$method = $_SERVER['REQUEST_METHOD'];

// Обработка статики
$publicPath = __DIR__ . '/public' . $uri;
if ($uri !== '/' && file_exists($publicPath) && is_file($publicPath)) {
    $extension = pathinfo($publicPath, PATHINFO_EXTENSION);
    $mimeType = match ($extension) {
        'css' => 'text/css',
        'js' => 'application/javascript',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'json' => 'application/json',
        default => mime_content_type($publicPath),
    };
    header('Content-Type: ' . $mimeType);
    echo file_get_contents($publicPath);
    exit;
}

require __DIR__ . '/bootstrap.php';

// CSRF проверка для POST запросов
if ($method === 'POST') {
    $token = $_POST['_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>';
        echo '<h1>403 Forbidden</h1>';
        echo '<p>CSRF token verification failed.</p>';
        echo '</body></html>';
        exit;
    }
}

// Простой роутер
$routes = [
    'GET /' => [App\Http\Controllers\ServiceController::class, 'index'],
    'GET /services/create' => [App\Http\Controllers\ServiceController::class, 'create'],
    'POST /services' => [App\Http\Controllers\ServiceController::class, 'store'],
    'GET /services/edit/{id}' => [App\Http\Controllers\ServiceController::class, 'edit'],
    'POST /services/update/{id}' => [App\Http\Controllers\ServiceController::class, 'update'],
    'POST /services/{id}/delete' => [App\Http\Controllers\ServiceController::class, 'destroy'],
];

$routeKey = $method . ' ' . $uri;

// Подстановка параметров маршрута
$params = [];
foreach ($routes as $route => $handler) {
    [$routeMethod, $routeUri] = explode(' ', $route);
    if ($routeMethod !== $method) continue;
    
    if ($routeUri === $uri) {
        $routeKey = $route;
        break;
    }
    
    // Проверка маршрутов с параметрами
    $pattern = preg_replace('/\{(\w+)\}/', '(\d+)', $routeUri);
    if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
        $params['id'] = $matches[1];
        $routeKey = $route;
        break;
    }
}

if (!isset($routes[$routeKey])) {
    abort(404);
}

[$controllerClass, $controllerMethod] = $routes[$routeKey];
$controller = new $controllerClass();

if ($params) {
    call_user_func_array([$controller, $controllerMethod], $params);
} else {
    $controller->$controllerMethod();
}
