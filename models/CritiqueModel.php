<?php
require_once __DIR__ . '/../config/database.php';

class CritiqueModel {
    private PDO $db;

    public function __construct() { $this->db = Database::getInstance(); }

    public function getAll(string $search = '', int $categorieId = 0, int $userId = 0): array {
        $sql = "SELECT c.*, u.pseudo,
                COUNT(DISTINCT l.id_user) as nb_likes,
                MAX(CASE WHEN l2.id_user = :uid THEN 1 ELSE 0 END) as user_liked
                FROM Critique c
                JOIN User u ON c.id_user = u.id
                LEFT JOIN `Like` l ON l.id_critique = c.id
                LEFT JOIN `Like` l2 ON l2.id_critique = c.id AND l2.id_user = :uid2";
        $params = [':uid' => $userId, ':uid2' => $userId];
        $where = [];
        if ($search) { $where[] = "c.titre LIKE :search"; $params[':search'] = "%$search%"; }
        if ($categorieId > 0) {
            $sql .= " JOIN Critique_Categorie cc ON cc.id_critique = c.id";
            $where[] = "cc.id_categorie = :cat"; $params[':cat'] = $categorieId;
        }
        if ($where) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " GROUP BY c.id ORDER BY c.epingle DESC, c.date_creation DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT c.*, u.pseudo FROM Critique c JOIN User u ON c.id_user = u.id WHERE c.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $titre, string $contenu, int $note, int $userId, array $categories, ?string $image = null): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO Critique (titre, contenu, note, date_creation, id_user, image) VALUES (?, ?, ?, CURDATE(), ?, ?)"
        );
        $stmt->execute([$titre, $contenu, $note, $userId, $image]);
        $critiqueId = (int)$this->db->lastInsertId();
        foreach ($categories as $catId) {
            $s = $this->db->prepare("INSERT IGNORE INTO Critique_Categorie VALUES (?, ?)");
            $s->execute([$critiqueId, (int)$catId]);
        }
        return true;
    }

    public function update(int $id, string $titre, string $contenu, int $note, ?string $image = null): bool {
        if ($image) {
            $stmt = $this->db->prepare("UPDATE Critique SET titre=?, contenu=?, note=?, image=? WHERE id=?");
            return $stmt->execute([$titre, $contenu, $note, $image, $id]);
        }
        $stmt = $this->db->prepare("UPDATE Critique SET titre=?, contenu=?, note=? WHERE id=?");
        return $stmt->execute([$titre, $contenu, $note, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM Critique WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleEpingle(int $id): bool {
        $stmt = $this->db->prepare("UPDATE Critique SET epingle = NOT epingle WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleLike(int $userId, int $critiqueId): array {
        $check = $this->db->prepare("SELECT * FROM `Like` WHERE id_user=? AND id_critique=?");
        $check->execute([$userId, $critiqueId]);
        if ($check->fetch()) {
            $this->db->prepare("DELETE FROM `Like` WHERE id_user=? AND id_critique=?")->execute([$userId, $critiqueId]);
            $liked = false;
        } else {
            $this->db->prepare("INSERT INTO `Like` VALUES (?,?)")->execute([$userId, $critiqueId]);
            $liked = true;
        }
        $count = $this->db->prepare("SELECT COUNT(*) FROM `Like` WHERE id_critique=?");
        $count->execute([$critiqueId]);
        return ['liked' => $liked, 'count' => (int)$count->fetchColumn()];
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT c.*, COUNT(l.id_user) as nb_likes
             FROM Critique c LEFT JOIN `Like` l ON l.id_critique = c.id
             WHERE c.id_user = ? GROUP BY c.id ORDER BY c.date_creation DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
