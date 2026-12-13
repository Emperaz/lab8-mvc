<?php

class GalleryController extends Controller
{
    // Главная: все уменьшенные копии, отсортированные по популярности
    public function index(): void
    {
        $imageModel = new Image();
        $images = $imageModel->getAllSortedByPopularity();
        $this->render('gallery/index', ['images' => $images]);
    }

    // Просмотр конкретной фотографии + счетчик просмотров + комментарии
    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('/lab8/');
        }

        $imageModel = new Image();
        $commentModel = new Comment();

        // Если отправлен новый комментарий (без требования авторизации)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
            $authorName = trim($_POST['author_name'] ?? '');
            $body = trim($_POST['body'] ?? '');
            if ($authorName !== '' && $body !== '') {
                $commentModel->create($id, $authorName, $body);
            }
            $this->redirect('/lab8/photo?id=' . $id);
        }

        // Проверяем наличие фото и увеличиваем число просмотров на 1
        $image = $imageModel->findById($id);
        if (!$image) {
            die("Изображение не найдено! <a href='/lab8/'>Вернуться в галерею</a>");
        }

        $imageModel->incrementViews($id);
        $image['views']++; // Отображаем уже актуальное число с учетом текущего клика

        $comments = $commentModel->getByImageId($id);

        $this->render('gallery/show', [
            'image' => $image,
            'comments' => $comments
        ]);
    }

    // Страница загрузки изображения и информации о пользователе
    public function upload(): void
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $alt = trim($_POST['alt'] ?? '');
            $file = $_FILES['photo'] ?? null;

            // Определяем пользователя: из сессии или из полей формы
            $userModel = new User();
            if (isset($_SESSION['user'])) {
                $userId = (int)$_SESSION['user']['id'];
            } else {
                $uName = trim($_POST['uploader_name'] ?? '');
                $uEmail = trim($_POST['uploader_email'] ?? '');
                if ($uName === '' || !filter_var($uEmail, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Укажите корректные имя и email загружающего пользователя.';
                } else {
                    $userId = $userModel->findOrCreateUploader($uName, $uEmail);
                }
            }

            if ($error === '') {
                if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Ошибка при выборе или загрузке файла.';
                } elseif ($file['size'] > 5 * 1024 * 1024) {
                    $error = 'Файл слишком большой (максимум 5 МБ).';
                } else {
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $imgInfo = @getimagesize($file['tmp_name']);

                    if (!in_array($ext, $allowed) || $imgInfo === false) {
                        $error = 'Разрешены только изображения (JPG, PNG, GIF, WEBP).';
                    } else {
                        $origDir = __DIR__ . '/../../uploads/originals/';
                        $thumbDir = __DIR__ . '/../../uploads/thumbs/';
                        if (!is_dir($origDir)) mkdir($origDir, 0777, true);
                        if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);

                        $newName = uniqid('img_') . '.' . $ext;
                        $origFull = $origDir . $newName;
                        $thumbFull = $thumbDir . $newName;

                        if (move_uploaded_file($file['tmp_name'], $origFull)) {
                            $this->createThumbnail($origFull, $thumbFull, $ext, 300);

                            if ($title === '') $title = pathinfo($file['name'], PATHINFO_FILENAME);
                            if ($alt === '') $alt = $title;

                            $imageModel = new Image();
                            $imageModel->create(
                                $userId,
                                $file['name'],
                                'uploads/originals/' . $newName,
                                'uploads/thumbs/' . $newName,
                                $title,
                                $alt
                            );
                            $this->redirect('/lab8/');
                        } else {
                            $error = 'Не удалось сохранить файл в директорию uploads.';
                        }
                    }
                }
            }
        }

        $this->render('gallery/upload', ['error' => $error, 'success' => $success]);
    }

    // Редактирование SEO-полей title и alt (edit.php)
    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $imageModel = new Image();
        $image = $imageModel->findById($id);

        if (!$image) {
            die("Фотография не найдена! <a href='/lab8/'>На главную</a>");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $alt = trim($_POST['alt'] ?? '');
            $imageModel->updateSeo($id, $title, $alt);
            $this->redirect('/lab8/photo?id=' . $id);
        }

        $this->render('gallery/edit', ['image' => $image]);
    }

    // Вспомогательная генерация миниатюры (GD)
    private function createThumbnail(string $src, string $dest, string $ext, int $targetW = 300): void
    {
        if (!function_exists('imagecreatetruecolor')) {
            copy($src, $dest);
            return;
        }
        list($w, $h) = getimagesize($src);
        if ($w <= $targetW) {
            copy($src, $dest);
            return;
        }
        $newH = (int)round($h * ($targetW / $w));

        $srcImg = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($src),
            'png'         => @imagecreatefrompng($src),
            'gif'         => @imagecreatefromgif($src),
            'webp'        => @imagecreatefromwebp($src),
            default       => null,
        };

        if (!$srcImg) {
            copy($src, $dest);
            return;
        }

        $thumb = imagecreatetruecolor($targetW, $newH);
        if ($ext === 'png' || $ext === 'webp') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $targetW, $newH, $w, $h);

        match ($ext) {
            'jpg', 'jpeg' => imagejpeg($thumb, $dest, 85),
            'png'         => imagepng($thumb, $dest, 8),
            'gif'         => imagegif($thumb, $dest),
            'webp'        => imagewebp($thumb, $dest, 85),
            default       => null,
        };
    }
}