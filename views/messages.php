<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <h2>💬 Сообщения</h2>

<?php if ($selectedUser): ?>
    <h3>Чат с <a href="index.php?page=profile&id=<?= $selectedUser['id'] ?>"><?= htmlspecialchars($selectedUser['username']) ?></a></h3>

    <div class="chat-container">
        <?php if (empty($messages)): ?>
            <div class="empty-state">Начните разговор! Напишите первое сообщение.</div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="chat-message <?= $msg['sender_id'] == $_SESSION['user_id'] ? 'sent' : 'received' ?>">
                    <a href="index.php?page=profile&id=<?= $msg['sender_id'] ?>" style="color: inherit; text-decoration: none;">
                        <strong><?= htmlspecialchars($msg['username']) ?></strong>
                    </a>
                    <p><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                    <small><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <form method="POST" class="message-form">
        <input type="hidden" name="receiver_id" value="<?= $selectedUser['id'] ?>">
        <textarea name="content" placeholder="Напишите сообщение..." required></textarea>
        <button type="submit">Отправить</button>
    </form>
<?php else: ?>
    <p style="color: var(--text-secondary); margin-bottom: 20px;">Выберите пользователя из списка ниже, чтобы начать общение:</p>
<?php endif; ?>

    <h3>👥 Пользователи</h3>
<?php foreach ($users as $user): ?>
    <?php if ($user['id'] != $_SESSION['user_id'] && (!$selectedUser || $user['id'] != $selectedUser['id'])): ?>
        <div class="user-item">
            <a href="index.php?page=profile&id=<?= $user['id'] ?>" style="text-decoration: none; color: inherit; flex: 1;">
                <strong>👤 <?= htmlspecialchars($user['username']) ?></strong>
                <?php if (!empty($user['full_name'])): ?>
                    <span style="color: var(--text-secondary); margin-left: 10px;"><?= htmlspecialchars($user['full_name']) ?></span>
                <?php endif; ?>
            </a>
            <a href="index.php?page=messages&with=<?= $user['id'] ?>" style="padding: 8px 16px; background: var(--accent); color: white; border-radius: 6px; text-decoration: none;">💬 Написать</a>
        </div>
    <?php endif; ?>
<?php endforeach; ?>