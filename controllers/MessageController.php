<?php
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/User.php';

class MessageController {
    public static function show() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $users = User::getAll();
        $messages = [];
        $selectedUser = null;

        // Если выбран собеседник
        if (isset($_GET['with'])) {
            $selectedUserId = $_GET['with'];
            $selectedUser = User::getById($selectedUserId);
            $messages = Message::getConversation($_SESSION['user_id'], $selectedUserId);

            // Отмечаем сообщения как прочитанные
            Message::markAsRead($_SESSION['user_id'], $selectedUserId);
        }

        // Отправка сообщения
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id'], $_POST['content'])) {
            $content = trim($_POST['content']);
            if (!empty($content)) {
                Message::send($_SESSION['user_id'], $_POST['receiver_id'], $content);

                // Если мы уже в чате с этим пользователем, обновляем сообщения
                if (isset($_GET['with']) && $_GET['with'] == $_POST['receiver_id']) {
                    $messages = Message::getConversation($_SESSION['user_id'], $_POST['receiver_id']);
                } else {
                    header('Location: index.php?page=messages&with=' . $_POST['receiver_id']);
                    exit;
                }
            }
        }

        $view = __DIR__ . '/../views/messages.php';
        require __DIR__ . '/../views/layout.php';
    }
}