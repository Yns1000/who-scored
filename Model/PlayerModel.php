<?php
require_once 'Database.php';

class PlayerModel {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    public function getAllPlayers(): array {
        $stmt = $this->pdo->query("SELECT players.*, clubs.name AS club_name FROM players LEFT JOIN clubs ON players.club_id = clubs.id ORDER BY players.full_name ASC");
        return $stmt->fetchAll();
    }
    public function addPlayer(int $clubId, string $fullName, int $number): void {
        $stmt = $this->pdo->prepare("INSERT INTO players (club_id, full_name, number) VALUES (?, ?, ?)");
        $stmt->execute([$clubId, $fullName, $number]);
    }
    public function deletePlayer(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM players WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function updatePlayer(int $id, int $clubId, string $fullName, int $number): void {
        $stmt = $this->pdo->prepare("UPDATE players SET club_id = ?, full_name = ?, number = ? WHERE id = ?");
        $stmt->execute([$clubId, $fullName, $number, $id]);
    }
}