<?php
require_once 'Database.php';

class ClubModel {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    public function getAllClubs(): array {
        $stmt = $this->pdo->query("SELECT * FROM clubs ORDER BY name ASC");
        return $stmt->fetchAll();
    }
    public function addClub(string $name, string $city): void {
        $stmt = $this->pdo->prepare("INSERT INTO clubs (name, city) VALUES (?, ?)");
        $stmt->execute([$name, $city]);
    }
    public function deleteClub(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM clubs WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function updateClub(int $id, string $name, string $city): void {
        $stmt = $this->pdo->prepare("UPDATE clubs SET name = ?, city = ? WHERE id = ?");
        $stmt->execute([$name, $city, $id]);
    }
}