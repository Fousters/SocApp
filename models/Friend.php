<?php
require_once __DIR__ . '/../config/database.php';

class Friend {
    public static function sendRequest($userId, $friendId) {
        $db = Database::getInstance();

        // Проверяем, не существует ли уже заявка
        $stmt = $db->prepare("SELECT id FROM friendships WHERE (user_id = ? AND friend_id = ?) OR (user_id = ? AND friend_id = ?)");
        $stmt->execute([$userId, $friendId, $friendId, $userId]);
        if ($stmt->fetch()) {
            return false;
        }

        $stmt = $db->prepare("INSERT INTO friendships (user_id, friend_id, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$userId, $friendId]);
    }

    public static function acceptRequest($userId, $friendId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE friendships SET status = 'accepted' WHERE user_id = ? AND friend_id = ?");
        return $stmt->execute([$friendId, $userId]);
    }

    public static function rejectRequest($userId, $friendId) {
        $db = Database::getInstance();
        // Удаляем заявку полностью
        $stmt = $db->prepare("DELETE FROM friendships WHERE user_id = ? AND friend_id = ?");
        return $stmt->execute([$friendId, $userId]);
    }

    public static function removeFriend($userId, $friendId) {
        $db = Database::getInstance();
        // Удаляем запись о дружбе в обе стороны (user_id→friend_id и friend_id→user_id)
        $stmt = $db->prepare("DELETE FROM friendships WHERE (user_id = ? AND friend_id = ?) OR (user_id = ? AND friend_id = ?)");
        return $stmt->execute([$userId, $friendId, $friendId, $userId]);
    }

    public static function getFriends($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT DISTINCT u.* FROM users u 
            JOIN friendships f ON (
                (f.user_id = ? AND f.friend_id = u.id) OR 
                (f.friend_id = ? AND f.user_id = u.id)
            )
            WHERE f.status = 'accepted'
        ");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public static function getPendingRequests($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT DISTINCT u.* FROM users u 
            JOIN friendships f ON u.id = f.user_id
            WHERE f.friend_id = ? AND f.status = 'pending'
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}