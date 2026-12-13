<?php

class Image
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Сортировка по популярности (числу просмотров по убыванию)
    public function getAllSortedByPopularity(): array
    {
        $sql = "SELECT images.*, users.name AS author_name 
                FROM images 
                JOIN users ON images.user_id = users.id 
                ORDER BY images.views DESC, images.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT images.*, users.name AS author_name, users.email AS author_email 
                FROM images 
                JOIN users ON images.user_id = users.id 
                WHERE images.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function incrementViews(int $id): void
    {
        $stmt = $this->db->prepare("UPDATE images SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function create(int $userId, string $filename, string $origPath, string $thumbPath, string $title, string $alt): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO images (user_id, filename, orig_path, thumb_path, title, alt, views) VALUES (?, ?, ?, ?, ?, ?, 0)"
        );
        $stmt->execute([$userId, $filename, $origPath, $thumbPath, $title, $alt]);
        return (int)$this->db->lastInsertId();
    }

    public function updateSeo(int $id, string $title, string $alt): bool
    {
        $stmt = $this->db->prepare("UPDATE images SET title = ?, alt = ? WHERE id = ?");
        return $stmt->execute([$title, $alt, $id]);
    }
}