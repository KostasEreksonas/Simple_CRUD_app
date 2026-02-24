<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    public function findByUsernameOrEmail(string $login): ?array {
        $stmt = $this->db->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = :l OR email = :l'
        );
        $stmt->execute([':l' => $login]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function exists(string $username, string $email): bool {
        $stmt = $this->db->prepare(
            'SELECT id FROM users WHERE username = :u OR email = :e'
        );
        $stmt->execute([':u' => $username, ':e' => $email]);
        return (bool)$stmt->fetch();
    }

    public function create(string $username, string $email, string $password): void {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)'
        );
        $stmt->execute([':u' => $username, ':e' => $email, ':p' => $hash]);
    }
}
