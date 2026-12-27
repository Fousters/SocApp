<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController {
    public static function show() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $user = User::getById($_SESSION['user_id']);
        $posts = Post::getByUser($_SESSION['user_id']);
        $view = __DIR__ . '/../views/profile.php';
        require __DIR__ . '/../views/layout.php';
    }
}