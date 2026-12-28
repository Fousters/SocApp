<?php
require_once __DIR__ . '/../models/User.php';

class AvatarController {
    private static $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private static $maxSize = 5 * 1024 * 1024; // 5 МБ

    public static function upload() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Ошибка загрузки файла";
            header('Location: index.php?page=profile');
            exit;
        }

        $file = $_FILES['avatar'];

        // Проверка размера
        if ($file['size'] > self::$maxSize) {
            $_SESSION['error'] = "Файл слишком большой (макс. 5 МБ)";
            header('Location: index.php?page=profile');
            exit;
        }

        // Проверка типа
        if (!in_array($file['type'], self::$allowedTypes)) {
            $_SESSION['error'] = "Недопустимый тип файла. Разрешены: JPG, PNG, GIF, WEBP";
            header('Location: index.php?page=profile');
            exit;
        }

        // Создание папки, если нет
        $uploadDir = __DIR__ . '/../uploads/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Удаляем старую аватарку (если она не default)
        $oldUser = User::getById($_SESSION['user_id']);
        if (!empty($oldUser['avatar']) && $oldUser['avatar'] !== 'avatars/default.png') {
            $oldPath = __DIR__ . '/../uploads/' . $oldUser['avatar'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Генерация уникального имени
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            $avatarPath = 'uploads/avatars/' . $newName;
            User::updateAvatar($_SESSION['user_id'], $avatarPath);
            $_SESSION['success'] = "Аватарка успешно обновлена!";
        } else {
            $_SESSION['error'] = "Не удалось сохранить файл";
        }

        header('Location: index.php?page=profile');
        exit;
    }

    public static function remove() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        $user = User::getById($_SESSION['user_id']);

        // Удаляем файл, если он не default
        if (!empty($user['avatar']) && $user['avatar'] !== 'avatars/default.png') {
            $filePath = __DIR__ . '/../uploads/' . $user['avatar'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Устанавливаем default
        User::updateAvatar($_SESSION['user_id'], 'avatars/default.png');
        $_SESSION['success'] = "Аватарка удалена";

        header('Location: index.php?page=profile');
        exit;
    }
}