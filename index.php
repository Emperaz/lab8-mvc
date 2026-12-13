<?php
session_name('LAB8_SESSID');
session_start();

// Подключаем ядро и модели
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/app/Core/Controller.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Image.php';
require_once __DIR__ . '/app/Models/Comment.php';
require_once __DIR__ . '/app/Controllers/GalleryController.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/AdminController.php';

// Определяем маршрут (поддерживаем и clean URL /photo, и /photo.php из задания)
$rawRoute = $_GET['route'] ?? 'index';
$route = trim(str_replace('.php', '', $rawRoute), '/');
if ($route === '') $route = 'index';

// Маршрутизация к контроллерам
switch ($route) {
    case 'index':
        (new GalleryController())->index();
        break;
    case 'photo':
        (new GalleryController())->show();
        break;
    case 'upload':
        (new GalleryController())->upload();
        break;
    case 'edit':
        (new GalleryController())->edit();
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->register();
        break;
    case 'forgot':
        (new AuthController())->forgotPassword();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'admin':
        (new AdminController())->index();
        break;
    default:
        http_response_code(404);
        echo "<h1>404 — Страница не найдена</h1><a href='/lab8/'>На главную</a>";
        break;
}