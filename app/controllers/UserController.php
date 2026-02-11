<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validation;
use App\Models\User;

class UserController extends Controller
{

    public function __construct()
    {
        $this->authorize('admin');
    }

    public function index()
    {
        // Fetch users (should add method to User model)
        // For MVP, assume User::all() exists or use raw query
        $db = \App\Core\Database::getInstance()->getConnection();
        $users = $db->query("SELECT * FROM users")->fetchAll();
        $this->view('admin.users.index', ['users' => $users]);
    }

    public function create()
    {
        $this->view('admin.users.create');
    }

    public function store()
    {
        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        // Validate required fields
        $required = ['name', 'email', 'password', 'confirm_password'];
        $errors = Validation::validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            $this->view('admin.users.create', ['errors' => $errors]);
            return;
        }

        // Validate email
        if (!Validation::validateEmail($_POST['email'])) {
            $this->view('admin.users.create', ['errors' => ['Email inválido.']]);
            return;
        }

        // Validate password match
        if ($_POST['password'] !== $_POST['confirm_password']) {
            $this->view('admin.users.create', ['errors' => ['As senhas não coincidem.']]);
            return;
        }

        // Validate password strength
        if (strlen($_POST['password']) < 6) {
            $this->view('admin.users.create', ['errors' => ['A senha deve ter no mínimo 6 caracteres.']]);
            return;
        }

        // Check if email already exists
        $userModel = new User();
        if ($userModel->findByEmail($_POST['email'])) {
            $this->view('admin.users.create', ['errors' => ['Este email já está cadastrado.']]);
            return;
        }

        // Sanitize input data
        $data = [
            'name' => Validation::sanitizeString($_POST['name']),
            'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
            'password' => $_POST['password'], // Will be hashed in model
            'role' => $_POST['role'] ?? 'staff',
            'status' => $_POST['status'] ?? 'active'
        ];

        $userModel->create($data);
        flash_success('Usuário criado com sucesso!');
        $this->redirect('/users');
    }
}
