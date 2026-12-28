<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <h2>👥 Друзья</h2>

<?php if (!empty($pendingRequests)): ?>
    <h3>📩 Входящие заявки (<?= count($pendingRequests) ?>)</h3>
    <?php foreach ($pendingRequests as $request): ?>
        <div class="friend-item">
            <a href="index.php?page=profile&id=<?= $request['id'] ?>" style="text-decoration: none; color: inherit;">
                <strong>👤 <?= htmlspecialchars($request['username']) ?></strong>
                <?php if (!empty($request['full_name'])): ?>
                    <span style="color: var(--text-secondary); margin-left: 10px;"><?= htmlspecialchars($request['full_name']) ?></span>
                <?php endif; ?>
            </a>
            <div style="display: flex; gap: 8px;">
                <form method="POST" action="index.php?page=accept_friend" style="display: inline;">
                    <input type="hidden" name="friend_id" value="<?= $request['id'] ?>">
                    <button type="submit" class="success">✅ Принять</button>
                </form>
                <form method="POST" action="index.php?page=reject_friend" style="display: inline;">
                    <input type="hidden" name="friend_id" value="<?= $request['id'] ?>">
                    <button type="submit" class="danger">❌ Отклонить</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <h3>✅ Мои друзья (<?= count($friends) ?>)</h3>
<?php if (empty($friends)): ?>
    <div class="empty-state">У вас пока нет друзей</div>
<?php else: ?>
    <?php foreach ($friends as $friend): ?>
        <div class="friend-item">
            <a href="index.php?page=profile&id=<?= $friend['id'] ?>" style="text-decoration: none; color: inherit; flex: 1;">
                <strong>👤 <?= htmlspecialchars($friend['username']) ?></strong>
                <?php if (!empty($friend['full_name'])): ?>
                    <span style="color: var(--text-secondary); margin-left: 10px;"><?= htmlspecialchars($friend['full_name']) ?></span>
                <?php endif; ?>
            </a>
            <div style="display: flex; gap: 8px;">
                <a href="index.php?page=messages&with=<?= $friend['id'] ?>" style="padding: 8px 16px; background: var(--accent); color: white; border-radius: 6px; text-decoration: none; font-size: 14px;">💬 Написать</a>
                <form method="POST" action="index.php?page=remove_friend" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого пользователя из друзей?');">
                    <input type="hidden" name="friend_id" value="<?= $friend['id'] ?>">
                    <button type="submit" class="danger">🗑️ Удалить</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <h3>🔍 Все пользователи</h3>
<?php if (empty($availableUsers)): ?>
    <div class="empty-state">Нет доступных пользователей для добавления</div>
<?php else: ?>
    <?php foreach ($availableUsers as $user): ?>
        <div class="user-item">
            <a href="index.php?page=profile&id=<?= $user['id'] ?>" style="text-decoration: none; color: inherit; flex: 1;">
                <strong>👤 <?= htmlspecialchars($user['username']) ?></strong>
                <?php if (!empty($user['full_name'])): ?>
                    <span style="color: var(--text-secondary); margin-left: 10px;"><?= htmlspecialchars($user['full_name']) ?></span>
                <?php endif; ?>
            </a>
            <form method="POST" action="index.php?page=add_friend" style="display: inline;">
                <input type="hidden" name="friend_id" value="<?= $user['id'] ?>">
                <button type="submit" class="success">➕ Добавить в друзья</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>