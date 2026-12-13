<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея MVC — Лабораторная работа №8</title>
    <link rel="stylesheet" href="/lab8/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="nav-container">
        <a href="/lab8/" class="brand">📷 PhotoMVC</a>
        <nav class="nav-links">
            <a href="/lab8/">Галерея (Популярные)</a>
            <a href="/lab8/upload">Загрузить фото</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="/lab8/admin">Пользователи и комментарии</a>
                <span class="user-badge">
                    <?= htmlspecialchars($_SESSION['user']['name']) ?>
                    (<?= $_SESSION['user']['role'] === 'admin' ? 'Админ' : 'Пользователь' ?>)
                </span>
                <a href="/lab8/logout" class="btn-logout">Выйти</a>
            <?php else: ?>
                <a href="/lab8/login">Вход</a>
                <a href="/lab8/register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-container">