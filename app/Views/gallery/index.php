<div class="page-header">
    <h1>Галерея изображений</h1>
    <p>Фотографии отсортированы по популярности (числу просмотров)</p>
    <a href="/lab8/upload" class="btn btn-primary">+ Добавить новое фото</a>
</div>

<?php if (empty($images)): ?>
    <div class="card empty-state">
        <p>В базе данных пока нет изображений.</p>
        <a href="/lab8/upload" class="btn btn-primary">Загрузить первую фотографию</a>
    </div>
<?php else: ?>
    <div class="gallery-grid">
        <?php foreach ($images as $img): ?>
            <div class="photo-card">
                <a href="/lab8/photo?id=<?= $img['id'] ?>" class="thumb-link">
                    <img src="/lab8/<?= htmlspecialchars($img['thumb_path']) ?>"
                         alt="<?= htmlspecialchars($img['alt']) ?>"
                         title="<?= htmlspecialchars($img['title']) ?>">
                </a>
                <div class="photo-meta">
                    <h3><?= htmlspecialchars($img['title'] ?: $img['filename']) ?></h3>
                    <div class="meta-row">
                        <span>👤 <?= htmlspecialchars($img['author_name']) ?></span>
                        <span class="views-badge">👁️ <?= (int)$img['views'] ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>