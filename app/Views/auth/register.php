<div class="card form-card">
    <h2>Регистрация</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Имя *</label>
            <input type="text" name="name" required placeholder="Ваше имя">
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required placeholder="email@example.com">
        </div>
        <div class="form-group">
            <label>Пароль (от 4 символов) *</label>
            <input type="password" name="password" required minlength="4">
        </div>
        <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
    </form>
    <div class="auth-links">
        Уже есть аккаунт? <a href="/lab8/login">Войти</a>
    </div>
</div>