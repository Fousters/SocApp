<h2>Регистрация</h2>
<?php if (isset($error)): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Имя пользователя" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <input type="text" name="full_name" placeholder="Полное имя">
    <button type="submit">Зарегистрироваться</button>
</form>
<p>Уже есть аккаунт? <a href="index.php?page=login">Войти</a></p>