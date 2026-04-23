<?php

namespace App\Models;

use App\Database;
use PDO;

class Post
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM posts ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }


    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM posts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $post = $stmt->fetch();

        return $post ?: null;
    }

    public function create(string $title, string $content, int $userId): array
    {
        $stmt = $this->db->prepare(
            'INSERT INTO posts (title, content, user_id) VALUES (:title, :content, :user_id)'
        );
        $stmt->execute([
            'title'   => $title,
            'content' => $content,
            'user_id' => $userId,
        ]);

        $id = (int) $this->db->lastInsertId();
        return $this->find($id);
    }

    public function update(int $id, string $title, string $content): array
    {
        $stmt = $this->db->prepare(
            'UPDATE posts SET title = :title, content = :content WHERE id = :id'
        );
        $stmt->execute([
            'title'   => $title,
            'content' => $content,
            'id'      => $id,
        ]);

        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
