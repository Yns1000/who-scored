<?php
require_once 'Model/MatchModel.php';
require_once 'Model/ClubModel.php';
require_once 'Model/PlayerModel.php';

class MatchController {
    private MatchModel $model;
    private ClubModel $clubModel;
    private PlayerModel $playerModel;
    public function __construct() {
        $this->model = new MatchModel();
        $this->clubModel = new ClubModel();
        $this->playerModel = new PlayerModel();
    }
    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->processAction();
            header("Location: index.php?page=matches");
            exit;
        }

        $currentMatch = $this->model->getCurrentMatch();
        $historyMatches = $this->model->getHistory();

        $allClubs = $this->clubModel->getAllClubs();
        $allPlayers = $this->playerModel->getAllPlayers();

        $scorers = [1 => [], 2 => []];
        if ($currentMatch) {
            $rawScorers = $this->model->getScorers((int)$currentMatch['id']);
            foreach ($rawScorers as $row) {
                $scorers[$row['team_side']][] = $row;
            }
        }

        require 'View/match_view.php';
    }
    private function processAction(): void {
        $action = $_POST['action'];

        if ($action === 'start') {
            $this->model->createMatch((int)$_POST['club1_id'], (int)$_POST['club2_id']);
        } elseif ($action === 'score' && isset($_POST['match_id'])) {
            $this->model->addScorer((int)$_POST['match_id'], (int)$_POST['team'], (int)$_POST['player_id']);
        } elseif ($action === 'end' && isset($_POST['match_id'])) {
            $this->model->endMatch((int)$_POST['match_id']);
        } elseif ($action === 'delete_match' && isset($_POST['match_id'])) {
            $this->model->deleteMatch((int)$_POST['match_id']);
        } elseif ($action === 'update_match' && isset($_POST['match_id'])) {
            $this->model->updateMatch((int)$_POST['match_id'], (int)$_POST['club1_id'], (int)$_POST['club2_id'], (int)$_POST['score1'], (int)$_POST['score2']);
        } elseif ($action === 'delete_scorer' && isset($_POST['scorer_id'])) {
            $this->model->deleteScorer((int)$_POST['scorer_id'], (int)$_POST['match_id'], (int)$_POST['team_side']);
        }
    }
}