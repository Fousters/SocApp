<div class="create-post">
    <form method="POST" action="index.php?page=post" enctype="multipart/form-data">
        <textarea name="content" placeholder="Что у вас нового?"></textarea>
        <div class="file-input-wrapper">
            <label for="media-upload">📎 Прикрепить файл</label>
            <input type="file" id="media-upload" name="media" accept="image/*,video/*">
            <span class="file-name" id="file-name">Файл не выбран</span>
        </div>
        <button type="submit" style="margin-top: 12px; width: 100%;">Опубликовать</button>
    </form>
</div>

<h2>Лента новостей</h2>

<?php if (empty($posts)): ?>
    <div class="empty-state">Пока нет постов. Будьте первым!</div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <div class="post-header">
                <img src="<?= htmlspecialchars($post['avatar'] ?: 'uploads/avatars/default.png') ?>"
                     alt="<?= htmlspecialchars($post['username']) ?>"
                     class="avatar avatar-small">
                <a href="index.php?page=profile&id=<?= $post['user_id'] ?>" class="post-author">
                    <?= htmlspecialchars($post['username']) ?>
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
                            Ваш браузер не поддерживает видео.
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

                <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                    <form method="POST" action="index.php?page=delete_post" style="display: inline; margin-left: auto;" onsubmit="return confirm('Вы уверены, что хотите удалить этот пост?');">
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        <button type="submit" class="danger" style="padding: 6px 14px; font-size: 14px;">🗑️ Удалить</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
    document.getElementById('media-upload').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Файл не выбран';
        document.getElementById('file-name').textContent = fileName;
    });
</script>