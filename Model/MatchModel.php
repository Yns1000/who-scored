<?php
require_once 'Database.php';

class MatchModel {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    public function createMatch(int $club1Id, int $club2Id): void {
        $stmt = $this->pdo->prepare("INSERT INTO matches (club1_id, club2_id) VALUES (?, ?)");
        $stmt->execute([$club1Id, $club2Id]);
    }
    public function getCurrentMatch() {
        $stmt = $this->pdo->query("
            SELECT m.*, c1.name AS club1_name, c2.name AS club2_name
            FROM matches m
            JOIN clubs c1 ON m.club1_id = c1.id
            JOIN clubs c2 ON m.club2_id = c2.id
            WHERE m.is_finished = 0 
            ORDER BY m.id DESC LIMIT 1
        ");
        return $stmt->fetch();
    }
    public function getHistory(): array {
        $stmt = $this->pdo->query("
            SELECT m.*, c1.name AS club1_name, c2.name AS club2_name
            FROM matches m
            JOIN clubs c1 ON m.club1_id = c1.id
            JOIN clubs c2 ON m.club2_id = c2.id
            WHERE m.is_finished = 1 
            ORDER BY m.id DESC
        ");
        return $stmt->fetchAll();
    }
    public function addScorer(int $matchId, int $teamSide, int $playerId): void {
        $stmt = $this->pdo->prepare("INSERT INTO scorers (match_id, team_side, player_id) VALUES (?, ?, ?)");
        $stmt->execute([$matchId, $teamSide, $playerId]);

        $scoreField = $teamSide === 1 ? 'score1' : 'score2';
        $stmtUpdate = $this->pdo->prepare("UPDATE matches SET $scoreField = $scoreField + 1 WHERE id = ?");
        $stmtUpdate->execute([$matchId]);
    }
    public function getScorers(int $matchId): array {
        $stmt = $this->pdo->prepare("
            SELECT s.*, p.full_name AS player_name
            FROM scorers s
            JOIN players p ON s.player_id = p.id
            WHERE s.match_id = ?
        ");
        $stmt->execute([$matchId]);
        return $stmt->fetchAll();
    }
    public function endMatch(int $matchId): void {
        $stmt = $this->pdo->prepare("UPDATE matches SET is_finished = 1 WHERE id = ?");
        $stmt->execute([$matchId]);
    }
    public function updateMatch(int $id, int $club1Id, int $club2Id, int $score1, int $score2): void {
        $stmt = $this->pdo->prepare("UPDATE matches SET club1_id = ?, club2_id = ?, score1 = ?, score2 = ? WHERE id = ?");
        $stmt->execute([$club1Id, $club2Id, $score1, $score2, $id]);
    }
    public function deleteMatch(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM matches WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function deleteScorer(int $scorerId, int $matchId, int $teamSide): void {
        $stmt = $this->pdo->prepare("DELETE FROM scorers WHERE id = ?");
        $stmt->execute([$scorerId]);

        $scoreField = $teamSide === 1 ? 'score1' : 'score2';
        $stmtUpdate = $this->pdo->prepare("UPDATE matches SET $scoreField = GREATEST($scoreField - 1, 0) WHERE id = ?");
        $stmtUpdate->execute([$matchId]);
    }
}