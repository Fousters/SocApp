<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';

class PostController {
    private static $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm'];
    private static $maxSize = 10 * 1024 * 1024; // 10 МБ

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
            $mediaPath = null;
            $mediaType = null;

            // Обработка загруженного файла
            if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['media'];

                // Проверка размера
                if ($file['size'] > self::$maxSize) {
                    $_SESSION['error'] = "Файл слишком большой (макс. 10 МБ)";
                    header('Location: index.php');
                    exit;
                }

                // Проверка типа
                if (!in_array($file['type'], self::$allowedTypes)) {
                    $_SESSION['error'] = "Недопустимый тип файла";
                    header('Location: index.php');
                    exit;
                }

                // Создание папки uploads, если нет
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Генерация уникального имени
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newName = uniqid('post_', true) . '.' . $ext;
                $destPath = $uploadDir . $newName;

                if (move_uploaded_file($file['tmp_name'], $destPath)) {
                    $mediaPath = 'uploads/' . $newName;

                    // Определяем тип медиа
                    if (strpos($file['type'], 'image/') === 0) {
                        $mediaType = 'image';
                    } elseif (strpos($file['type'], 'video/') === 0) {
                        $mediaType = 'video';
                    }
                }
            }

            if (!empty($content) || $mediaPath) {
                Post::create($_SESSION['user_id'], $content, $mediaPath, $mediaType);
                $_SESSION['success'] = "Пост опубликован!";
            } else {
                $_SESSION['error'] = "Пост должен содержать текст или медиа";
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

        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header('Location: ' . $referer);
        exit;
    }

    public static function delete() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $postId = $_POST['post_id'] ?? null;
        if ($postId) {
            $result = Post::delete($postId, $_SESSION['user_id']);
            if ($result) {
                $_SESSION['success'] = "Пост удалён.";
            } else {
                $_SESSION['error'] = "Не удалось удалить пост или вы не являетесь его автором.";
            }
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header('Location: ' . $referer);
        exit;
    }
}