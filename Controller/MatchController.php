<?php
require_once 'Model/MatchModel.php';

class MatchController {
    private $model;

    public function __construct() {
        $this->model = new MatchModel();
    }

    /**
     * Ici, on gère les requêtes POST pour démarrer un match, ajouter un buteur ou terminer un match. Ensuite, on récupère les données nécessaires pour afficher la vue.
     */
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->processAction();
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        $currentMatch = $this->model->getCurrentMatch();
        $historyMatches = $this->model->getHistory();

        $scorers = [];
        if ($currentMatch) {
            $rawScorers = $this->model->getScorers($currentMatch['id']);
            foreach ($rawScorers as $row) {
                $scorers[$row['team_side']][] = $row['player_name'];
            }
        }

        require 'View/match_view.php';
    }

    /**
     * Cette méthode traite les différentes actions envoyées via POST : démarrer un match, ajouter un buteur ou terminer un match. Elle utilise les méthodes du modèle pour effectuer les actions.
     */
    private function processAction() {
        $action = $_POST['action'];

        if ($action === 'start') {
            $this->model->createMatch($_POST['club1'], $_POST['club2']);
        } elseif ($action === 'score' && isset($_POST['match_id'])) {
            $player = trim($_POST['player_name']);
            if (!empty($player)) {
                $this->model->addScorer((int)$_POST['match_id'], (int)$_POST['team'], $player);
            }
        } elseif ($action === 'end' && isset($_POST['match_id'])) {
            $this->model->endMatch((int)$_POST['match_id']);
        }
    }
}