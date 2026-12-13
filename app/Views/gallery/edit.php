<div class="mb-20">
    <a href="/lab8/photo?id=<?= $image['id'] ?>" class="back-link">← Вернуться к фотографии</a>
</div>

<div class="card form-card">
    <h2>Редактирование SEO-атрибутов картинки</h2>
    <div style="text-align: center; margin-bottom: 15px;">
        <img src="/lab8/<?= htmlspecialchars($image['thumb_path']) ?>" alt="" style="max-width: 200px; border-radius: 6px;">
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Атрибут title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($image['title']) ?>" required>
        </div>
        <div class="form-group">
            <label>Атрибут alt:</label>
            <input type="text" name="alt" value="<?= htmlspecialchars($image['alt']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Сохранить изменения</button>
    </form>
</div>