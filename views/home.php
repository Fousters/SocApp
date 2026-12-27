<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<h2>📰 Лента новостей</h2>

<form method="POST" action="index.php?page=post" style="margin-bottom: 30px;">
    <textarea name="content" placeholder="Что у вас нового? Поделитесь мыслями..." required></textarea>
    <button type="submit">Опубликовать</button>
</form>

<div class="posts">
    <?php if (empty($posts)): ?>
        <div class="empty-state">Пока нет постов. Будьте первым!</div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <strong>👤 <?= htmlspecialchars($post['username']) ?></strong>
                <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <small>📅 <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></small>

                <form method="POST" action="index.php?page=like" style="display: inline; margin-top: 10px;">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <button type="submit" class="like-btn">
                        <?= $post['user_liked'] ? '❤️' : '🤍' ?> <?= $post['likes_count'] ?>
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>