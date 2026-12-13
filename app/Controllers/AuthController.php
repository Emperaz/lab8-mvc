<?php

class AuthController extends Controller
{
    public function login(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass = trim($_POST['password'] ?? '');

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($pass, $user['password'])) {
                $_SESSION['user'] = [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role']
                ];
                $this->redirect('/lab8/');
            } else {
                $error = 'Неверный email или пароль!';
            }
        }

        $this->render('auth/login', ['error' => $error]);
    }

    public function register(): void
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass = trim($_POST['password'] ?? '');

            if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($pass) < 4) {
                $error = 'Проверьте корректность полей (пароль от 4 символов).';
            } else {
                $userModel = new User();
                if ($userModel->findByEmail($email)) {
                    $error = 'Пользователь с таким email уже зарегистрирован!';
                } else {
                    $userModel->create($name, $email, $pass, 'user');
                    $success = 'Вы успешно зарегистрированы! Теперь можете войти.';
                }
            }
        }

        $this->render('auth/register', ['error' => $error, 'success' => $success]);
    }

    // Восстановление пароля (генерация токена + смена пароля)
    public function forgotPassword(): void
    {
        $error = '';
        $message = '';
        $resetLink = '';
        $token = $_GET['token'] ?? '';
        $userModel = new User();

        // Шаг 2: Установка нового пароля по токену
        if ($token !== '') {
            $user = $userModel->findByResetToken($token);
            if (!$user) {
                $error = 'Недействительный или устаревший токен сброса пароля.';
            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $newPass = trim($_POST['new_password'] ?? '');
                if (mb_strlen($newPass) < 4) {
                    $error = 'Новый пароль должен быть не короче 4 символов.';
                } else {
                    $userModel->updatePassword((int)$user['id'], $newPass);
                    $message = 'Пароль успешно изменен! Теперь вы можете <a href="/lab8/login">войти</a>.';
                    $token = '';
                }
            }
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Шаг 1: Запрос сброса пароля по email
            $email = trim($_POST['email'] ?? '');
            $user = $userModel->findByEmail($email);
            if (!$user) {
                $error = 'Пользователь с таким email не найден.';
            } else {
                $generatedToken = bin2hex(random_bytes(16));
                $userModel->setResetToken($email, $generatedToken);
                $resetLink = '/lab8/forgot?token=' . $generatedToken;
                $message = 'Токен восстановления создан! На реальном сервере ссылка уходит на почту, а для локальной проверки перейдите по ссылке ниже:';
            }
        }

        $this->render('auth/forgot', [
            'error'     => $error,
            'message'   => $message,
            'resetLink' => $resetLink,
            'token'     => $token
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $this->redirect('/lab8/');
    }
}