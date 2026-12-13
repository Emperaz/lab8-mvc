<div class="mb-20">
    <a href="/lab8/" class="back-link">← Вернуться в галерею</a>
</div>

<div class="card photo-full-card">
    <div class="full-img-wrap">
        <img src="/lab8/<?= htmlspecialchars($image['orig_path']) ?>"
             alt="<?= htmlspecialchars($image['alt']) ?>"
             title="<?= htmlspecialchars($image['title']) ?>">
    </div>

    <div class="full-info">
        <h1><?= htmlspecialchars($image['title'] ?: $image['filename']) ?></h1>
        <p class="seo-debug">
            <strong>SEO атрибуты:</strong>
            <code>title="<?= htmlspecialchars($image['title']) ?>"</code> |
            <code>alt="<?= htmlspecialchars($image['alt']) ?>"</code>
        </p>
        <div class="stats-bar">
            <span><strong>Число просмотров:</strong> <?= (int)$image['views'] ?></span>
            <span><strong>Добавил:</strong> <?= htmlspecialchars($image['author_name']) ?></span>
            <span><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($image['created_at'])) ?></span>
        </div>
        <div class="actions-bar">
            <a href="/lab8/edit?id=<?= $image['id'] ?>" class="btn btn-secondary">✏️ Редактировать title и alt (SEO)</a>
        </div>
    </div>
</div>

<!-- Секция комментариев (без авторизации) -->
<div class="card comments-section">
    <h2>Комментарии (<?= count($comments) ?>)</h2>

    <form method="POST" action="/lab8/photo?id=<?= $image['id'] ?>" class="comment-form">
        <div class="form-group">
            <label>Ваше имя *</label>
            <input type="text" name="author_name" required
                   value="<?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['name']) : '' ?>"
                   placeholder="Например: Алексей">
        </div>
        <div class="form-group">
            <label>Текст комментария *</label>
            <textarea name="body" rows="3" required placeholder="Напишите ваш комментарий к фото..."></textarea>
        </div>
        <button type="submit" name="add_comment" class="btn btn-primary">Отправить комментарий</button>
    </form>

    <div class="comments-list">
        <?php if (empty($comments)): ?>
            <p class="text-muted">Комментариев пока нет. Будьте первым!</p>
        <?php else: ?>
            <?php foreach ($comments as $c): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <strong><?= htmlspecialchars($c['author_name']) ?></strong>
                        <span><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></span>
                    </div>
                    <p><?= nl2br(htmlspecialchars($c['body'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>