<?php

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = '127.0.0.1';
            $db   = 'lab8_gallery';
            $user = 'root';
            $pass = ''; // В XAMPP пароль по умолчанию пустой
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
                self::seedDefaultUsers(self::$instance);
            } catch (PDOException $e) {
                die("Ошибка подключения к БД: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    // Автоматически создаем администратора и обычного пользователя при первом запуске
    private static function seedDefaultUsers(PDO $pdo): void
    {
        $count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($count === 0) {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute(['Администратор', 'admin@mail.ru', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
            $stmt->execute(['Иван (Пользователь)', 'ivan@mail.ru', password_hash('user123', PASSWORD_DEFAULT), 'user']);
        }
    }
}