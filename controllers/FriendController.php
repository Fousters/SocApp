<?php
require_once __DIR__ . '/../models/Friend.php';
require_once __DIR__ . '/../models/User.php';

class FriendController {
    public static function list() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $currentUserId = $_SESSION['user_id'];

        // Получаем списки
        $friends = Friend::getFriends($currentUserId);
        $pendingRequests = Friend::getPendingRequests($currentUserId);
        $allUsers = User::getAll();

        // Собираем ID тех, кого НЕ нужно показывать в "Все пользователи"
        $excludedIds = [$currentUserId]; // Исключаем себя

        foreach ($friends as $friend) {
            $excludedIds[] = $friend['id'];
        }
        foreach ($pendingRequests as $req) {
            $excludedIds[] = $req['id'];
        }

        // Фильтруем список всех пользователей
        $availableUsers = [];
        foreach ($allUsers as $user) {
            if (!in_array($user['id'], $excludedIds)) {
                $availableUsers[] = $user;
            }
        }

        // Передаём данные во view
        $view = __DIR__ . '/../views/friends.php';
        require __DIR__ . '/../views/layout.php';
    }

    public static function add() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=friends');
            exit;
        }

        $friendId = $_POST['friend_id'] ?? null;
        if ($friendId && $friendId != $_SESSION['user_id']) {
            Friend::sendRequest($_SESSION['user_id'], $friendId);
            $_SESSION['success'] = "Заявка в друзья отправлена!";
        }

        header('Location: index.php?page=friends');
        exit;
    }

    public static function accept() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=friends');
            exit;
        }

        $friendId = $_POST['friend_id'] ?? null;
        if ($friendId) {
            Friend::acceptRequest($_SESSION['user_id'], $friendId);
            $_SESSION['success'] = "Заявка принята! Теперь вы друзья.";
        }

        header('Location: index.php?page=friends');
        exit;
    }
}