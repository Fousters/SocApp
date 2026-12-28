<div class="profile-header">
    <div class="profile-avatar-section">
        <div class="avatar-wrapper">
            <img src="<?= htmlspecialchars($user['avatar'] ?: 'uploads/avatars/default.png') ?>"
                 alt="Аватар"
                 class="avatar avatar-xlarge">
        </div>
        <div class="avatar-info">
            <h2 style="margin-bottom: 8px;">👤 <?= htmlspecialchars($user['username']) ?></h2>
            <?php if (!empty($user['full_name'])): ?>
                <p><strong>Имя:</strong> <?= htmlspecialchars($user['full_name']) ?></p>
            <?php endif; ?>

            <!-- Отображение биографии -->
            <?php if (!empty($user['bio'])): ?>
                <div style="margin-top: 12px; padding: 12px; background: var(--bg-tertiary); border-radius: var(--radius); border-left: 3px solid var(--accent);">
                    <p style="font-size: 14px; line-height: 1.6; margin: 0; color: var(--text-primary);">
                        <?= nl2br(htmlspecialchars($user['bio'])) ?>
                    </p>
                </div>
            <?php elseif ($user['id'] == $_SESSION['user_id']): ?>
                <p style="margin-top: 12px; font-size: 13px; color: var(--text-muted); font-style: italic;">
                    Биография не заполнена
                </p>
            <?php endif; ?>

            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <?php endif; ?>
            <p style="margin-top: 10px; font-size: 13px; color: var(--text-muted);">
                Зарегистрирован: <?= date('d.m.Y', strtotime($user['created_at'])) ?>
            </p>
        </div>
    </div>

    <?php if ($user['id'] == $_SESSION['user_id']): ?>
        <!-- Форма смены аватарки -->
        <div class="avatar-upload-form">
            <h4>📷 Изменить аватарку</h4>
            <form method="POST" action="index.php?page=upload_avatar" enctype="multipart/form-data">
                <input type="file" name="avatar" accept="image/*" required>
                <div class="avatar-actions">
                    <button type="submit">Загрузить</button>
                    <form method="POST" action="index.php?page=remove_avatar" style="display: inline;" onsubmit="return confirm('Удалить аватарку?');">
                        <button type="submit" class="danger">Удалить</button>
                    </form>
                </div>
            </form>
            <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">
                Допустимые форматы: JPG, PNG, GIF, WEBP. Максимум 5 МБ.
            </p>
        </div>

        <!-- Форма редактирования имени и ника -->
        <div class="card" style="margin-top: 20px;">
            <h3>⚙️ Настройки профиля</h3>
            <form method="POST" action="index.php?page=profile">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-group">
                    <label for="username">Никнейм</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="full_name">Имя</label>
                    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">
                </div>
                <button type="submit">Сохранить изменения</button>
            </form>
        </div>

        <!-- Отдельная форма для биографии -->
        <div class="card">
            <h3>📝 О себе</h3>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">
                Расскажите немного о себе — эта информация будет видна другим пользователям
            </p>
            <form method="POST" action="index.php?page=profile">
                <input type="hidden" name="update_bio" value="1">
                <div class="form-group">
                    <textarea id="bio" name="bio" rows="4" placeholder="Напишите что-нибудь о себе..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                </div>
                <button type="submit">Сохранить биографию</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<!-- СПИСОК ПОСТОВ -->
<h3>Посты пользователя (<?= count($posts) ?>)</h3>

<?php if (empty($posts)): ?>
    <div class="empty-state">У пользователя пока нет постов</div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <div class="post-header">
                <img src="<?= htmlspecialchars($user['avatar'] ?: 'uploads/avatars/default.png') ?>"
                     alt="<?= htmlspecialchars($user['username']) ?>"
                     class="avatar avatar-small">
                <a href="index.php?page=profile&id=<?= $post['user_id'] ?>" class="post-author">
                    <?= htmlspecialchars($user['username']) ?>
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