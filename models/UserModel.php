<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private PDO $db;

    public function __construct() { $this->db = Database::getInstance(); }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM User WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $pseudo, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO User (pseudo, email, password, role) VALUES (?, ?, ?, 0)");
        return $stmt->execute([$pseudo, $email, $hash]);
    }

    public function getAll(): array {
        return $this->db->query("SELECT id, pseudo, email, role FROM User")->fetchAll();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM User WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateRole(int $id, int $role): bool {
        $stmt = $this->db->prepare("UPDATE User SET role = ? WHERE id = ?");
        return $stmt->execute([$role, $id]);
    }
}
