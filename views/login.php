<h2>Вход</h2>
<?php if (isset($error)): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <button type="submit">Войти</button>
</form>
<p>Нет аккаунта? <a href="index.php?page=register">Зарегистрироваться</a></p>