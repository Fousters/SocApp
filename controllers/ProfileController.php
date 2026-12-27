<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController {
    public static function show() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = $_GET['id'] ?? $_SESSION['user_id'];
        $user = User::getById($userId);

        if (!$user) {
            header('Location: index.php');
            exit;
        }

        $posts = Post::getByUser($userId);
        $view = __DIR__ . '/../views/profile.php';
        require __DIR__ . '/../views/layout.php';
    }
}