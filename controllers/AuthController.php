<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Session.php';

class AuthController {
    private UserModel $model;

    public function __construct() {
        Session::start();
        $this->model = new UserModel();
    }

    public function login(): void {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->model->findByEmail($_POST['email'] ?? '');
            if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
                Session::set('user_id', $user['id']);
                Session::set('pseudo', $user['pseudo']);
                Session::set('role', $user['role']);
                header('Location: /');
                exit;
            }
            $error = "Email ou mot de passe incorrect.";
        }
        require __DIR__ . '/../views/user/login.php';
    }

    public function register(): void {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pseudo = trim($_POST['pseudo'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($pseudo && $email && $password) {
                $this->model->create($pseudo, $email, $password);
                header('Location: /login');
                exit;
            }
            $error = "Tous les champs sont obligatoires.";
        }
        require __DIR__ . '/../views/user/register.php';
    }

    public function logout(): void {
        Session::destroy();
        header('Location: /');
        exit;
    }
}
