<?php
require_once __DIR__ . '/../Models/Users.php';

class LoginController {
    public function login(): void {
        if (isset($_SESSION['user'])) {
            header('Location: /html/Projet_TechStock/public/index.php?action=home');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new Users();
            $user = $userModel->findByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role']
                ];
                header('Location: /html/Projet_TechStock/public/index.php?action=home');
                exit;
            }

            $error = 'Identifiant ou mot de passe incorrect.';
        }

        require_once __DIR__ . '/../Views/login/login.php';
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('Location: /html/Projet_TechStock/public/index.php?action=login');
        exit;
    }
}