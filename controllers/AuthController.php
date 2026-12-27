<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public static function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = User::login($_POST['email'], $_POST['password']);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            }
            $error = "Неверный email или пароль";
        }
        $view = __DIR__ . '/../views/login.php';
        require __DIR__ . '/../views/layout.php';
    }

    public static function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = User::register($_POST['username'], $_POST['email'],
                $_POST['password'], $_POST['full_name']);
            if ($ok) {
                header('Location: index.php?page=login');
                exit;
            }
            $error = "Ошибка регистрации";
        }
        $view = __DIR__ . '/../views/register.php';
        require __DIR__ . '/../views/layout.php';
    }

    public static function logout() {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}