<div class="card">
    <h1>Управление данными (Роль: <?= $isAdmin ? 'Администратор' : 'Обычный пользователь' ?>)</h1>
    <p class="text-muted">
        <?php if ($isAdmin): ?>
            Вы вошли как <strong>Администратор</strong>: вам доступно редактирование и удаление любых пользователей и комментариев.
        <?php else: ?>
            Вы вошли как <strong>Обычный пользователь</strong>: вы можете редактировать только свой профиль и свои комментарии.
        <?php endif; ?>
    </p>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- 1. Таблица пользователей -->
    <h2 class="mt-20">Таблица пользователей</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <?php $canEditUser = $isAdmin || ((int)$u['id'] === (int)$currentUser['id']); ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <?php if ($canEditUser): ?>
                        <form method="POST" action="/lab8/admin">
                            <input type="hidden" name="action" value="update_user">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <td><input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" required></td>
                            <td><input type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>" required></td>
                            <td>
                                <?php if ($isAdmin): ?>
                                    <select name="role">
                                        <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                    </select>
                                <?php else: ?>
                                    <span class="role-badge"><?= htmlspecialchars($u['role']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="action-cell">
                                <button type="submit" class="btn btn-sm btn-primary">Сохранить</button>
                        </form>
                        <?php if ($isAdmin && (int)$u['id'] !== (int)$currentUser['id']): ?>
                            <form method="POST" action="/lab8/admin" style="display:inline;" onsubmit="return confirm('Удалить пользователя?');">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                            </form>
                        <?php endif; ?>
                        </td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="role-badge"><?= htmlspecialchars($u['role']) ?></span></td>
                        <td><span class="text-muted">Только чтение</span></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 2. Таблица комментариев -->
    <h2 class="mt-20">Таблица комментариев</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Фотография</th>
                <th>Автор</th>
                <th>Комментарий</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($comments)): ?>
                <tr><td colspan="5" style="text-align: center;">Комментариев пока нет.</td></tr>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                    <?php $canEditComment = $isAdmin || ($c['author_name'] === $currentUser['name']); ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><a href="/lab8/photo?id=<?= $c['image_id'] ?>"><?= htmlspecialchars($c['image_title'] ?: $c['filename']) ?></a></td>
                        <?php if ($canEditComment): ?>
                            <form method="POST" action="/lab8/admin">
                                <input type="hidden" name="action" value="update_comment">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <td><input type="text" name="author_name" value="<?= htmlspecialchars($c['author_name']) ?>" required></td>
                                <td><input type="text" name="body" value="<?= htmlspecialchars($c['body']) ?>" required style="width: 100%;"></td>
                                <td class="action-cell">
                                    <button type="submit" class="btn btn-sm btn-primary">Сохранить</button>
                            </form>
                            <form method="POST" action="/lab8/admin" style="display:inline;" onsubmit="return confirm('Удалить комментарий?');">
                                <input type="hidden" name="action" value="delete_comment">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                            </form>
                            </td>
                        <?php else: ?>
                            <td><?= htmlspecialchars($c['author_name']) ?></td>
                            <td><?= htmlspecialchars($c['body']) ?></td>
                            <td><span class="text-muted">Только чтение</span></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>