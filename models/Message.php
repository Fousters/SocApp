<?php
require_once __DIR__ . '/../config/database.php';

class Message {
    public static function send($senderId, $receiverId, $content) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
        return $stmt->execute([$senderId, $receiverId, $content]);
    }

    public static function getConversation($userId1, $userId2) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT m.*, u.username FROM messages m 
                              JOIN users u ON m.sender_id = u.id
                              WHERE (sender_id = ? AND receiver_id = ?) 
                                 OR (sender_id = ? AND receiver_id = ?)
                              ORDER BY created_at ASC");
        $stmt->execute([$userId1, $userId2, $userId2, $userId1]);
        return $stmt->fetchAll();
    }

    public static function markAsRead($userId, $senderId) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE messages SET is_read = TRUE WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE");
        return $stmt->execute([$senderId, $userId]);
    }
}