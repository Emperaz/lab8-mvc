<div class="card form-card">
    <h2>Авторизация</h2>

    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Регистрация завершена! Войдите в систему.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required placeholder="admin@mail.ru">
        </div>
        <div class="form-group">
            <label>Пароль *</label>
            <input type="password" name="password" required placeholder="******">
        </div>
        <button type="submit" class="btn btn-primary w-100">Войти</button>
    </form>

    <div class="auth-links">
        <a href="/lab8/register">Регистрация</a> |
        <a href="/lab8/forgot">Забыли пароль?</a>
    </div>

    <div class="demo-creds">
        <strong>Готовые аккаунты для проверки ролей:</strong><br>
        Администратор: <code>admin@mail.ru</code> / <code>admin123</code><br>
        Обычный пользователь: <code>ivan@mail.ru</code> / <code>user123</code>
    </div>
</div>