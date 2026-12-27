<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Социальная сеть</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<header>
    <a href="index.php" class="logo">SocialNet</a>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php">Лента</a>
            <a href="index.php?page=profile">Профиль</a>
            <a href="index.php?page=friends">Друзья</a>
            <a href="index.php?page=messages">Сообщения</a>
            <a href="index.php?page=logout">Выйти (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        <?php else: ?>
            <a href="index.php?page=login">Вход</a>
            <a href="index.php?page=register">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if (isset($view)) require $view; ?>
</main>
</body>
</html>