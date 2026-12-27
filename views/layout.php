<?php
// Определяем тему
$currentTheme = 'light';
if (isset($_SESSION['user_id'])) {
    $currentUser = \User::getById($_SESSION['user_id']);
    $currentTheme = $currentUser['theme'] ?? 'light';
} elseif (isset($_SESSION['theme'])) {
    $currentTheme = $_SESSION['theme'];
}

// Определяем текущую страницу для подсветки активной вкладки
$currentPage = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="ru" data-theme="<?= htmlspecialchars($currentTheme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Социальная сеть</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<header>
    <a href="index.php" class="logo">SocialNet</a>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php" <?= ($currentPage === 'home') ? 'class="active"' : '' ?>>Лента</a>
            <a href="index.php?page=profile" <?= ($currentPage === 'profile') ? 'class="active"' : '' ?>>Профиль</a>
            <a href="index.php?page=friends" <?= ($currentPage === 'friends') ? 'class="active"' : '' ?>>Друзья</a>
            <a href="index.php?page=messages" <?= ($currentPage === 'messages') ? 'class="active"' : '' ?>>Сообщения</a>
            <form method="POST" action="index.php?page=toggle_theme" style="display: inline;">
                <button type="submit" class="theme-toggle">
                    <?= $currentTheme === 'dark' ? '☀️ Светлая' : '🌙 Тёмная' ?>
                </button>
            </form>
            <a href="index.php?page=logout">Выйти</a>
        <?php else: ?>
            <a href="index.php?page=login" <?= ($currentPage === 'login') ? 'class="active"' : '' ?>>Вход</a>
            <a href="index.php?page=register" <?= ($currentPage === 'register') ? 'class="active"' : '' ?>>Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($view)) require $view; ?>
</main>
</body>
</html>