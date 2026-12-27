<?php
require_once __DIR__ . '/../config/database.php';

class Friend {
    public static function sendRequest($userId, $friendId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO friendships (user_id, friend_id, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$userId, $friendId]);
    }

    public static function acceptRequest($userId, $friendId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE friendships SET status = 'accepted' WHERE user_id = ? AND friend_id = ?");
        return $stmt->execute([$friendId, $userId]);
    }

    public static function getFriends($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT u.* FROM users u 
                              JOIN friendships f ON (u.id = f.friend_id OR u.id = f.user_id)
                              WHERE (f.user_id = ? OR f.friend_id = ?) AND f.status = 'accepted'");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public static function getPendingRequests($userId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT u.* FROM users u 
                              JOIN friendships f ON u.id = f.user_id
                              WHERE f.friend_id = ? AND f.status = 'pending'");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}