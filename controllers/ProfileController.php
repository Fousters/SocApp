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

        // Обработка формы редактирования профиля (ник и имя)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile']) && $userId == $_SESSION['user_id']) {
            $newUsername = trim($_POST['username'] ?? '');
            $newFullName = trim($_POST['full_name'] ?? '');

            if (!empty($newUsername)) {
                $result = User::updateProfile($_SESSION['user_id'], $newUsername, $newFullName);

                if ($result === 'success') {
                    $_SESSION['username'] = $newUsername;
                    $_SESSION['success'] = "Профиль успешно обновлён!";
                    $user = User::getById($_SESSION['user_id']);
                } elseif ($result === 'username_taken') {
                    $_SESSION['error'] = "Этот никнейм уже занят другим пользователем.";
                } else {
                    $_SESSION['error'] = "Ошибка при обновлении профиля.";
                }
            } else {
                $_SESSION['error'] = "Никнейм не может быть пустым.";
            }
        }

        // Обработка формы редактирования биографии
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bio']) && $userId == $_SESSION['user_id']) {
            $newBio = trim($_POST['bio'] ?? '');

            if (User::updateBio($_SESSION['user_id'], $newBio)) {
                $_SESSION['success'] = "Биография обновлена!";
                $user = User::getById($_SESSION['user_id']);
            } else {
                $_SESSION['error'] = "Ошибка при обновлении биографии.";
            }
        }

        $posts = Post::getByUser($userId);
        $view = __DIR__ . '/../views/profile.php';
        require __DIR__ . '/../views/layout.php';
    }
}