<?php
require_once __DIR__ . '/../config/database.php';

class User {
    public static function register($username, $email, $password, $fullName) {
        $db = Database::getInstance();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, full_name, theme, avatar)
                          VALUES (?, ?, ?, ?, 'light', 'uploads/avatars/default.png')");
        return $stmt->execute([$username, $email, $hash, $fullName]);
    }

    public static function login($email, $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }

    public static function getById($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getAll() {
        $db = Database::getInstance();
        return $db->query("SELECT id, username, full_name, avatar FROM users ORDER BY username")->fetchAll();
    }

    public static function setTheme($userId, $theme) {
        $db = Database::getInstance();
        $theme = in_array($theme, ['light', 'dark']) ? $theme : 'light';
        $stmt = $db->prepare("UPDATE users SET theme = ? WHERE id = ?");
        return $stmt->execute([$theme, $userId]);
    }

    public static function updateAvatar($userId, $avatarPath) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        return $stmt->execute([$avatarPath, $userId]);
    }

    public static function updateProfile($userId, $username, $fullName) {
        $db = Database::getInstance();

        // Проверяем, не занят ли новый никнейм другим пользователем
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $userId]);
        if ($stmt->fetch()) {
            return 'username_taken';
        }

        // Обновляем данные
        $stmt = $db->prepare("UPDATE users SET username = ?, full_name = ? WHERE id = ?");
        return $stmt->execute([$username, $fullName, $userId]) ? 'success' : 'error';
    }

    public static function updateBio($userId, $bio) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET bio = ? WHERE id = ?");
        return $stmt->execute([$bio, $userId]);
    }
}