<?php

namespace App\Controllers;

use App\Core\Controller;
use DatabaseConfig;
use PDO;

class AuthController extends Controller {
    public function loginForm() {
        session_start();
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }
        $this->view('login', ['title' => 'Login Admin']);
    }

    public function login() {
        session_start();
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $db = DatabaseConfig::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: ' . BASE_URL . '/admin');
            exit;
        } else {
            $this->view('login', ['title' => 'Login', 'error' => 'Credenciais inválidas']);
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
