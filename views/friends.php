<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <h2>👥 Друзья</h2>

<?php if (!empty($pendingRequests)): ?>
    <h3>📩 Входящие заявки (<?= count($pendingRequests) ?>)</h3>
    <?php foreach ($pendingRequests as $request): ?>
        <div class="friend-item">
            <strong>👤 <?= htmlspecialchars($request['username']) ?></strong>
            <form method="POST" action="index.php?page=accept_friend" style="display: inline;">
                <input type="hidden" name="friend_id" value="<?= $request['id'] ?>">
                <button type="submit" class="add-friend-btn">✅ Принять</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <h3>✅ Мои друзья (<?= count($friends) ?>)</h3>
<?php if (empty($friends)): ?>
    <div class="empty-state">У вас пока нет друзей</div>
<?php else: ?>
    <?php foreach ($friends as $friend): ?>
        <div class="friend-item">
            <div>
                <strong>👤 <?= htmlspecialchars($friend['username']) ?></strong>
                <?php if (!empty($friend['full_name'])): ?>
                    <span style="color: #65676b; margin-left: 10px;"><?= htmlspecialchars($friend['full_name']) ?></span>
                <?php endif; ?>
            </div>
            <a href="index.php?page=messages&with=<?= $friend['id'] ?>" style="padding: 8px 16px; background: #667eea; color: white; border-radius: 6px; text-decoration: none;">💬 Написать</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <h3>🔍 Все пользователи</h3>
<?php if (empty($availableUsers)): ?>
    <div class="empty-state">Нет доступных пользователей для добавления</div>
<?php else: ?>
    <?php foreach ($availableUsers as $user): ?>
        <div class="user-item">
            <div>
                <strong>👤 <?= htmlspecialchars($user['username']) ?></strong>
                <?php if (!empty($user['full_name'])): ?>
                    <span style="color: #65676b; margin-left: 10px;"><?= htmlspecialchars($user['full_name']) ?></span>
                <?php endif; ?>
            </div>
            <form method="POST" action="index.php?page=add_friend" style="display: inline;">
                <input type="hidden" name="friend_id" value="<?= $user['id'] ?>">
                <button type="submit" class="add-friend-btn">➕ Добавить в друзья</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>