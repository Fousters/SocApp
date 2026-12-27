<h2>Профиль: <?= htmlspecialchars($user['username']) ?></h2>
<p><strong>Имя:</strong> <?= htmlspecialchars($user['full_name']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<h3>Мои посты</h3>
<?php foreach ($posts as $post): ?>
    <div class="post">
        <p><?= htmlspecialchars($post['content']) ?></p>
        <small><?= $post['created_at'] ?></small>
    </div>
<?php endforeach; ?>