<?php
require_once __DIR__ . '/../config/database.php';

class Post {
    public static function create($userId, $content) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        return $stmt->execute([$userId, $content]);
    }

    public static function getFeed() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT p.*, u.username, u.avatar,
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0) . ") AS user_liked
                            FROM posts p JOIN users u ON p.user_id = u.id
                            ORDER BY p.created_at DESC");
        return $stmt->fetchAll();
    }

    public static function getByUser($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function toggleLike($userId, $postId) {
        $db = Database::getInstance();

        // Проверяем, лайкнул ли уже
        $stmt = $db->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Удаляем лайк
            $stmt = $db->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
            return $stmt->execute([$userId, $postId]);
        } else {
            // Добавляем лайк
            $stmt = $db->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
            return $stmt->execute([$userId, $postId]);
        }
    }
}