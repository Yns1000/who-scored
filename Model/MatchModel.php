<?php
require_once 'Database.php';

class MatchModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * On crée un match avec un insert pour deux clubs
     */
    public function createMatch($club1, $club2) {
        $stmt = $this->pdo->prepare("INSERT INTO matches (club1, club2) VALUES (?, ?)");
        $stmt->execute([$club1, $club2]);
    }

    /**
     * On récupère le match en cours (non terminé)
     */
    public function getCurrentMatch() {
        $stmt = $this->pdo->query("SELECT * FROM matches WHERE is_finished = 0 ORDER BY id DESC LIMIT 1");
        return $stmt->fetch();
    }

    /**
     * On récupère tous les matchs terminés pour l'historique
     */
    public function getHistory() {
        $stmt = $this->pdo->query("SELECT * FROM matches WHERE is_finished = 1 ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Ajoute un buteur à un match et met à jour le score.
     */
    public function addScorer($matchId, $team, $player) {
        $stmt = $this->pdo->prepare("INSERT INTO scorers (match_id, team_side, player_name) VALUES (?, ?, ?)");
        $stmt->execute([$matchId, $team, $player]);

        $scoreField = $team === 1 ? 'score1' : 'score2';
        $this->pdo->query("UPDATE matches SET $scoreField = $scoreField + 1 WHERE id = $matchId");
    }

    /**
     * Récupère les buteurs d'un match.
     */
    public function getScorers($matchId) {
        $stmt = $this->pdo->prepare("SELECT * FROM scorers WHERE match_id = ?");
        $stmt->execute([$matchId]);
        return $stmt->fetchAll();
    }

    /**
     * Termine un match en mettant à jour son statut.
     */
    public function endMatch($matchId) {
        $stmt = $this->pdo->prepare("UPDATE matches SET is_finished = 1 WHERE id = ?");
        $stmt->execute([$matchId]);
    }
}