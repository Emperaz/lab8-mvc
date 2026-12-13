<?php

class Comment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getByImageId(int $imageId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE image_id = ? ORDER BY created_at DESC");
        $stmt->execute([$imageId]);
        return $stmt->fetchAll();
    }

    public function getAllWithImages(): array
    {
        $sql = "SELECT comments.*, images.title AS image_title, images.filename 
                FROM comments 
                JOIN images ON comments.image_id = images.id 
                ORDER BY comments.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $imageId, string $authorName, string $body): int
    {
        $stmt = $this->db->prepare("INSERT INTO comments (image_id, author_name, body) VALUES (?, ?, ?)");
        $stmt->execute([$imageId, $authorName, $body]);
        return (int)$this->db->lastInsertId();
    }

    public function updateById(int $id, string $authorName, string $body): bool
    {
        $stmt = $this->db->prepare("UPDATE comments SET author_name = ?, body = ? WHERE id = ?");
        return $stmt->execute([$authorName, $body, $id]);
    }

    public function deleteById(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}