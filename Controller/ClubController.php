<?php
require_once 'Model/ClubModel.php';

class ClubController {
    private ClubModel $model;

    public function __construct() {
        $this->model = new ClubModel();
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->processAction();
            header("Location: index.php?page=clubs");
            exit;
        }

        $clubs = $this->model->getAllClubs();
        require 'View/club_view.php';
    }

    private function processAction(): void
    {
        $action = $_POST['action'];

        if ($action === 'add') {
            $this->model->addClub($_POST['name'], $_POST['city']);
        } elseif ($action === 'delete' && isset($_POST['id'])) {
            $this->model->deleteClub((int)$_POST['id']);
        } elseif ($action === 'update' && isset($_POST['id'])) {
            $this->model->updateClub((int)$_POST['id'], $_POST['name'], $_POST['city']);
        }
    }
}