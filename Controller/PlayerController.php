<?php
require_once 'Model/PlayerModel.php';
require_once 'Model/ClubModel.php';

class PlayerController {
    private PlayerModel $model;
    private ClubModel $clubModel;
    public function __construct() {
        $this->model = new PlayerModel();
        $this->clubModel = new ClubModel();
    }
    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->processAction();
            header("Location: index.php?page=players");
            exit;
        }

        $players = $this->model->getAllPlayers();
        $clubs = $this->clubModel->getAllClubs();
        require 'View/player_view.php';
    }
    private function processAction(): void {
        $action = $_POST['action'];

        if ($action === 'add') {
            $this->model->addPlayer((int)$_POST['club_id'], $_POST['full_name'], (int)$_POST['number']);
        } elseif ($action === 'delete' && isset($_POST['id'])) {
            $this->model->deletePlayer((int)$_POST['id']);
        } elseif ($action === 'update' && isset($_POST['id'])) {
            $this->model->updatePlayer((int)$_POST['id'], (int)$_POST['club_id'], $_POST['full_name'], (int)$_POST['number']);
        }
    }
}