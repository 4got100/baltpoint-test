<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

if (!function_exists('base_path')) {
    function base_path($path = '') {
        return __DIR__ . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/') : '');
    }
}

if (!function_exists('old')) {
    function old($key, $default = '') {
        return $_SESSION['old_input'][$key] ?? $default;
    }
}

if (!function_exists('session')) {
    function session($key = null) {
        if ($key === null) {
            return new class {
                public function get($key, $default = null) {
                    $value = $_SESSION['flash'][$key] ?? $default;
                    unset($_SESSION['flash'][$key]);
                    return $value;
                }
                public function has($key) {
                    return isset($_SESSION['flash'][$key]);
                }
                public function put($key, $value) {
                    $_SESSION['flash'][$key] = $value;
                }
                public function flash($key, $value) {
                    $this->put($key, $value);
                }
            };
        }
        return $_SESSION[$key] ?? null;
    }
}

if (!function_exists('redirect')) {
    function redirect($url = '/') {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field() {
        return '<input type="hidden" name="_token" value="' . htmlspecialchars(csrf_token()) . '">';
    }
}

if (!function_exists('verifyCsrfToken')) {
    function verifyCsrfToken($token) {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('abort')) {
    function abort($code, $message = '') {
        http_response_code($code);
        if ($code === 404) {
            echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body>';
            echo '<h1>404 Not Found</h1>';
            echo '<p>' . htmlspecialchars($message) . '</p>';
            echo '</body></html>';
        }
        exit;
    }
}

if (!function_exists('view')) {
    function view($file, $data = []) {
        extract($data);
        ob_start();
        require __DIR__ . '/resources/views/' . str_replace('.', '/', $file) . '.php';
        return ob_get_clean();
    }
}

$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => base_path('database/database.sqlite'),
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

session_start();

