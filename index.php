<?php
session_start();
require_once __DIR__ . '/config/database.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        require 'controllers/AuthController.php';
        AuthController::login();
        break;
    case 'register':
        require 'controllers/AuthController.php';
        AuthController::register();
        break;
    case 'logout':
        require 'controllers/AuthController.php';
        AuthController::logout();
        break;
    case 'profile':
        require 'controllers/ProfileController.php';
        ProfileController::show();
        break;
    case 'friends':
        require 'controllers/FriendController.php';
        FriendController::list();
        break;
    case 'add_friend':
        require 'controllers/FriendController.php';
        FriendController::add();
        break;
    case 'accept_friend':
        require 'controllers/FriendController.php';
        FriendController::accept();
        break;
    case 'messages':
        require 'controllers/MessageController.php';
        MessageController::show();
        break;
    case 'post':
        require 'controllers/PostController.php';
        PostController::create();
        break;
    case 'like':
        require 'controllers/PostController.php';
        PostController::like();
        break;
    default:
        require 'controllers/PostController.php';
        PostController::feed();
        break;
}