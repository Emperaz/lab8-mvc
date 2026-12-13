<div class="card form-card">
    <h2>Загрузить новое изображение</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php if (isset($_SESSION['user'])): ?>
            <div class="alert alert-info">
                Загрузка выполняется от имени авторизованного пользователя:
                <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
                (<?= htmlspecialchars($_SESSION['user']['email']) ?>)
            </div>
        <?php else: ?>
            <fieldset class="fieldset">
                <legend>Информация о пользователе (Загружающий)</legend>
                <div class="form-group">
                    <label>Ваше имя *</label>
                    <input type="text" name="uploader_name" required placeholder="Иван Петров">
                </div>
                <div class="form-group">
                    <label>Ваш Email *</label>
                    <input type="email" name="uploader_email" required placeholder="ivan@mail.ru">
                </div>
            </fieldset>
        <?php endif; ?>

        <div class="form-group">
            <label>SEO Заголовок (атрибут title):</label>
            <input type="text" name="title" placeholder="Закат в центре города">
        </div>

        <div class="form-group">
            <label>SEO Описание (атрибут alt):</label>
            <input type="text" name="alt" placeholder="Описание картинки для поисковиков">
        </div>

        <div class="form-group">
            <label>Выберите изображение (JPG, PNG, GIF, WEBP — до 5 МБ) *</label>
            <input type="file" name="photo" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Загрузить фотографию</button>
    </form>
</div>