<?php
require_once __DIR__ . '/../models/User.php';

class ThemeController {
    public static function toggle() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = User::getById($_SESSION['user_id']);
        $newTheme = ($user['theme'] === 'dark') ? 'light' : 'dark';

        User::setTheme($_SESSION['user_id'], $newTheme);
        $_SESSION['theme'] = $newTheme;

        // Возвращаемся на предыдущую страницу
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header('Location: ' . $referer);
        exit;
    }
}