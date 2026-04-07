<?php
require_once __DIR__ . '/../config/database.php';

class CategorieModel {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    public function getAll(): array {
        return $this->db->query("SELECT * FROM Categorie ORDER BY nom")->fetchAll();
    }
}
