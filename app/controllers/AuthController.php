<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Client;
use Google\Client as GoogleClient;

class AuthController extends Controller
{

    public function showLogin()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('admin.login');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->view('admin.login', ['error' => 'Email e senha são obrigatórios.']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status'] !== 'active') {
                $this->view('admin.login', ['error' => 'Conta inativa via administrador.']);
                return;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            $this->redirect('/dashboard');
        }
        else {
            $this->view('admin.login', ['error' => 'Credenciais inválidas.']);
        }
    }

    public function googleRedirect()
    {
        $client = $this->getGoogleClient();
        $authUrl = $client->createAuthUrl();
        $this->redirect($authUrl);
    }

    public function googleCallback()
    {
        $client = $this->getGoogleClient();

        if (!isset($_GET['code'])) {
            $this->redirect('/');
        }

        try {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            $client->setAccessToken($token);

            $google_oauth = new \Google\Service\Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();

            $data = [
                'google_id' => $google_account_info->id,
                'email' => $google_account_info->email,
                'name' => $google_account_info->name,
                'avatar_url' => $google_account_info->picture
            ];

            $clientModel = new Client();
            $clientId = $clientModel->createOrUpdate($data);

            $_SESSION['client_id'] = $clientId;
            $_SESSION['client_name'] = $data['name'];
            $_SESSION['client_avatar'] = $data['avatar_url'];

            $this->redirect('/');

        }
        catch (\Exception $e) {
            // Log error
            $this->redirect('/?error=google_auth_failed');
        }
    }

    public function logout()
    {
        // Check what we are logging out from
        if (isset($_SESSION['user_id'])) {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_role']);
            $redirect = '/staff/login';
        }

        if (isset($_SESSION['client_id'])) {
            unset($_SESSION['client_id']);
            $redirect = '/';
        }

        // Destory everything just in case
        session_destroy();

        $this->redirect($redirect ?? '/');
    }

    private function getGoogleClient()
    {
        $client = new GoogleClient();
        // Use htmlspecialchars instead of deprecated FILTER_SANITIZE_STRING
        $clientId = env('GOOGLE_CLIENT_ID');
        $clientSecret = env('GOOGLE_CLIENT_SECRET');
        $redirectUri = env('GOOGLE_REDIRECT_URI');
        
        if (empty($clientId) || empty($clientSecret) || empty($redirectUri)) {
            throw new \Exception('Google OAuth credentials not configured');
        }
        
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri(filter_var($redirectUri, FILTER_SANITIZE_URL));
        $client->addScope("email");
        $client->addScope("profile");
        return $client;
    }
}
