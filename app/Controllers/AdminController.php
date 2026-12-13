<?php

class AdminController extends Controller
{
    public function index(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/lab8/login');
        }

        $currentUser = $_SESSION['user'];
        $isAdmin = ($currentUser['role'] === 'admin');

        $userModel = new User();
        $commentModel = new Comment();

        $msg = '';
        $error = '';

        // Обработка POST-операций редактирования/удаления с проверкой ролей
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            // 1. Редактирование пользователя
            if ($action === 'update_user') {
                $targetId = (int)($_POST['id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $role = $_POST['role'] ?? 'user';

                if ($isAdmin) {
                    $userModel->updateById($targetId, $name, $email, $role);
                    // Если админ обновил сам себя — обновляем сессию
                    if ($targetId === (int)$currentUser['id']) {
                        $_SESSION['user']['name'] = $name;
                        $_SESSION['user']['email'] = $email;
                        $_SESSION['user']['role'] = $role;
                    }
                    $msg = 'Данные пользователя обновлены администратором.';
                } elseif ($targetId === (int)$currentUser['id']) {
                    // Обычный пользователь может менять только свой профиль и НЕ может менять свою роль
                    $userModel->updateById($targetId, $name, $email, null);
                    $_SESSION['user']['name'] = $name;
                    $_SESSION['user']['email'] = $email;
                    $msg = 'Ваш профиль обновлен.';
                } else {
                    $error = 'Доступ запрещен: обычный пользователь не может редактировать других пользователей!';
                }
            }

            // 2. Удаление пользователя (только администратор)
            if ($action === 'delete_user') {
                $targetId = (int)($_POST['id'] ?? 0);
                if (!$isAdmin) {
                    $error = 'Доступ запрещен: удалять пользователей может только администратор!';
                } elseif ($targetId === (int)$currentUser['id']) {
                    $error = 'Нельзя удалить самого себя!';
                } else {
                    $userModel->deleteById($targetId);
                    $msg = 'Пользователь удален.';
                }
            }

            // 3. Редактирование комментария
            if ($action === 'update_comment') {
                $cId = (int)($_POST['id'] ?? 0);
                $author = trim($_POST['author_name'] ?? '');
                $body = trim($_POST['body'] ?? '');
                $comment = $commentModel->findById($cId);

                if ($comment && ($isAdmin || $comment['author_name'] === $currentUser['name'])) {
                    $commentModel->updateById($cId, $author, $body);
                    $msg = 'Комментарий обновлен.';
                } else {
                    $error = 'Доступ запрещен: вы можете редактировать только свои комментарии!';
                }
            }

            // 4. Удаление комментария
            if ($action === 'delete_comment') {
                $cId = (int)($_POST['id'] ?? 0);
                $comment = $commentModel->findById($cId);

                if ($comment && ($isAdmin || $comment['author_name'] === $currentUser['name'])) {
                    $commentModel->deleteById($cId);
                    $msg = 'Комментарий удален.';
                } else {
                    $error = 'Доступ запрещен: вы можете удалять только свои комментарии!';
                }
            }

            // Обновляем текущую переменную из сессии
            $currentUser = $_SESSION['user'];
        }

        $users = $userModel->findAll();
        $comments = $commentModel->getAllWithImages();

        $this->render('admin/index', [
            'currentUser' => $currentUser,
            'isAdmin'     => $isAdmin,
            'users'       => $users,
            'comments'    => $comments,
            'msg'         => $msg,
            'error'       => $error
        ]);
    }
}