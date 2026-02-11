<?php
namespace App\Core;

class Controller
{
    protected function view($name, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $name) . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        }
        else {
            echo "View {$name} not found";
        }
    }

    protected function json($data, $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    protected function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }

    // Basic permission check helper
    protected function authorize($permission = null)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        // If specific permission needed, check user role/permissions
        // MVP: Admin has all access, Staff limited
        if ($permission === 'admin' && $_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo "Access Denied";
            exit;
        }
    }
}
