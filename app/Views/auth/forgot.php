<div class="card form-card">
    <h2>Восстановление пароля</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success">
            <?= $message ?>
            <?php if (!empty($resetLink)): ?>
                <div style="margin-top: 10px;">
                    <a href="<?= htmlspecialchars($resetLink) ?>" class="btn btn-primary">Сбросить пароль по этой ссылке</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($token) && empty($error)): ?>
        <form method="POST">
            <div class="form-group">
                <label>Введите новый пароль (от 4 символов) *</label>
                <input type="password" name="new_password" required minlength="4">
            </div>
            <button type="submit" class="btn btn-primary w-100">Сохранить новый пароль</button>
        </form>
    <?php elseif (empty($resetLink)): ?>
        <form method="POST">
            <div class="form-group">
                <label>Введите ваш Email для сброса пароля *</label>
                <input type="email" name="email" required placeholder="ivan@mail.ru">
            </div>
            <button type="submit" class="btn btn-primary w-100">Получить ссылку сброса</button>
        </form>
    <?php endif; ?>
</div>