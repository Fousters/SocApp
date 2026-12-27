<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';

class PostController {
    public static function feed() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $posts = Post::getFeed();
        $view = __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/layout.php';
    }

    public static function create() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content'] ?? '');
            if (!empty($content)) {
                Post::create($_SESSION['user_id'], $content);
                $_SESSION['success'] = "Пост успешно опубликован!";
            }
            header('Location: index.php');
            exit;
        }

        $view = __DIR__ . '/../views/post.php';
        require __DIR__ . '/../views/layout.php';
    }

    public static function like() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $postId = $_POST['post_id'] ?? null;
        if ($postId) {
            Post::toggleLike($_SESSION['user_id'], $postId);
        }

        header('Location: index.php');
        exit;
    }
}