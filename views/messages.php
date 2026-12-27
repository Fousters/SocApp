<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <h2>💬 Сообщения</h2>

<?php if ($selectedUser): ?>
    <h3>Чат с <?= htmlspecialchars($selectedUser['username']) ?></h3>

    <div class="chat-container">
        <?php if (empty($messages)): ?>
            <div class="empty-state">Начните разговор! Напишите первое сообщение.</div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="chat-message <?= $msg['sender_id'] == $_SESSION['user_id'] ? 'sent' : 'received' ?>">
                    <strong><?= htmlspecialchars($msg['username']) ?></strong>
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
    <p style="color: #65676b; margin-bottom: 20px;">Выберите пользователя из списка ниже, чтобы начать общение:</p>
<?php endif; ?>

    <h3>👥 Пользователи</h3>
<?php foreach ($users as $user): ?>
    <?php if ($user['id'] != $_SESSION['user_id'] && (!$selectedUser || $user['id'] != $selectedUser['id'])): ?>
        <div class="user-item">
            <div>
                <strong>👤 <?= htmlspecialchars($user['username']) ?></strong>
                <?php if ($user['full_name']): ?>
                    <span style="color: #65676b; margin-left: 10px;"><?= htmlspecialchars($user['full_name']) ?></span>
                <?php endif; ?>
            </div>
            <a href="index.php?page=messages&with=<?= $user['id'] ?>" style="padding: 8px 16px; background: #667eea; color: white; border-radius: 6px;">💬 Написать</a>
        </div>
    <?php endif; ?>
<?php endforeach; ?>