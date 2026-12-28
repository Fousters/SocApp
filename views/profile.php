<div class="profile-header">
    <h2>👤 <?= htmlspecialchars($user['username']) ?></h2>
    <?php if (!empty($user['full_name'])): ?>
        <p><strong>Имя:</strong> <?= htmlspecialchars($user['full_name']) ?></p>
    <?php endif; ?>
    <?php if ($user['id'] == $_SESSION['user_id']): ?>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <?php endif; ?>
    <p style="margin-top: 10px; font-size: 13px; color: var(--text-muted);">
        Зарегистрирован: <?= date('d.m.Y', strtotime($user['created_at'])) ?>
    </p>
</div>

<h3>Посты пользователя (<?= count($posts) ?>)</h3>

<?php if (empty($posts)): ?>
    <div class="empty-state">У пользователя пока нет постов</div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <div class="post-header">
                <a href="index.php?page=profile&id=<?= $post['user_id'] ?>" class="post-author">
                    👤 <?= htmlspecialchars($user['username']) ?>
                </a>
                <span class="post-date"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
            </div>

            <?php if (!empty($post['content'])): ?>
                <div class="post-content"><?= nl2br(htmlspecialchars($post['content'])) ?></div>
            <?php endif; ?>

            <?php if (!empty($post['image'])): ?>
                <div class="post-media">
                    <?php if ($post['media_type'] === 'video'): ?>
                        <video controls>
                            <source src="<?= htmlspecialchars($post['image']) ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <img src="<?= htmlspecialchars($post['image']) ?>" alt="Медиа поста">
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="post-actions">
                <form method="POST" action="index.php?page=like" style="display: inline;">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <button type="submit" class="like-btn <?= $post['user_liked'] ? 'liked' : '' ?>">
                        <?= $post['user_liked'] ? '❤️' : '🤍' ?> <?= $post['likes_count'] ?>
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>