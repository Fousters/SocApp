<?php
require_once __DIR__ . '/../config/database.php';

class Post {
    public static function create($userId, $content, $mediaPath = null, $mediaType = null) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO posts (user_id, content, image, media_type) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $content, $mediaPath, $mediaType]);
    }

    public static function getFeed() {
        $db = Database::getInstance();
        $currentUserId = $_SESSION['user_id'] ?? 0;
        $stmt = $db->prepare("SELECT p.*, u.username, u.avatar,
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) AS user_liked
                            FROM posts p JOIN users u ON p.user_id = u.id
                            ORDER BY p.created_at DESC");
        $stmt->execute([$currentUserId]);
        return $stmt->fetchAll();
    }

    public static function getByUser($userId) {
        $db = Database::getInstance();
        $currentUserId = $_SESSION['user_id'] ?? 0;
        $stmt = $db->prepare("SELECT p.*, 
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                            (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) AS user_liked
                            FROM posts p 
                            WHERE p.user_id = ? 
                            ORDER BY p.created_at DESC");
        $stmt->execute([$currentUserId, $userId]);
        return $stmt->fetchAll();
    }

    public static function toggleLike($userId, $postId) {
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $db->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
            return $stmt->execute([$userId, $postId]);
        } else {
            $stmt = $db->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
            return $stmt->execute([$userId, $postId]);
        }
    }
}