<?php
$page = $_GET['page'] ?? 'home';

if ($page === 'clubs') {
    require_once 'Controller/ClubController.php';
    $controller = new ClubController();
    $controller->handleRequest();
} elseif ($page === 'players') {
    require_once 'Controller/PlayerController.php';
    $controller = new PlayerController();
    $controller->handleRequest();
} elseif ($page === 'matches') {
    require_once 'Controller/MatchController.php';
    $controller = new MatchController();
    $controller->handleRequest();
} else {
    echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Menu Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaeaea;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .menu-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        h1 {
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
        }
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        li {
            margin-bottom: 15px;
        }
        a {
            display: block;
            padding: 15px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class='menu-container'>
        <h1>Gestion du Championnat</h1>
        <ul>
            <li><a href='?page=clubs'>Gestion des Clubs</a></li>
            <li><a href='?page=players'>Gestion des Joueurs</a></li>
            <li><a href='?page=matches'>Gestion des Matchs</a></li>
        </ul>
    </div>
</body>
</html>";
}