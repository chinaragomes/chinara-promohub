<?php

if (!function_exists('env')) {
    function env($key, $default = null) {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('asset')) {
    function asset($path) {
        $baseUrl = rtrim(env('APP_URL'), '/');
        // If path is external, return it as is
        if (strpos($path, 'http') === 0) {
            return $path;
        }
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('view')) {
    function view($name, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $name) . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View {$name} not found";
        }
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: " . $url);
        exit;
    }
}

if (!function_exists('json_response')) {
    function json_response($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field() {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf($token) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(419);
            die('CSRF token mismatch');
        }
    }
}

if (!function_exists('dd')) { // Dump and Die
    function dd($var) {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
        exit;
    }
}

if (!function_exists('flash')) {
    function flash($key, $value = null) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if ($value === null) {
            // Get and remove flash message
            $message = $_SESSION['flash'][$key] ?? null;
            unset($_SESSION['flash'][$key]);
            return $message;
        } else {
            // Set flash message
            if (!isset($_SESSION['flash'])) {
                $_SESSION['flash'] = [];
            }
            $_SESSION['flash'][$key] = $value;
        }
    }
}

if (!function_exists('flash_success')) {
    function flash_success($message) {
        flash('success', $message);
    }
}

if (!function_exists('flash_error')) {
    function flash_error($message) {
        flash('error', $message);
    }
}