<?php
namespace App\Models;

use App\Core\Model;

class Post extends Model {
    public function allForUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT id, title, body, created_at, updated_at
             FROM posts WHERE user_id = :uid ORDER BY created_at DESC'
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, string $title, string $body): void {
        $stmt = $this->db->prepare(
            'INSERT INTO posts (user_id, title, body) VALUES (:uid, :t, :b)'
        );
        $stmt->execute([':uid' => $userId, ':t' => $title, ':b' => $body]);
    }

    public function update(int $id, int $userId, string $title, string $body): void {
        $stmt = $this->db->prepare(
            'UPDATE posts SET title = :t, body = :b
             WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([':t' => $title, ':b' => $body, ':id' => $id, ':uid' => $userId]);
    }

    public function delete(int $id, int $userId): void {
        $stmt = $this->db->prepare(
            'DELETE FROM posts WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
    }
}
