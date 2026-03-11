<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Matchs</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; margin: 0; padding: 20px; background: #eaeaea; }
        .main-content { flex: 3; padding: 20px; background: #ffffff; border-radius: 8px; margin-right: 20px; }
        .sidebar { flex: 1; padding: 20px; background: #ffffff; border-radius: 8px; height: fit-content; }
        .scoreboard { display: flex; justify-content: space-between; align-items: flex-start; background: #333; color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .team { flex: 1; text-align: center; }
        .score { font-size: 60px; font-weight: bold; padding: 0 30px; margin-top: 20px; }
        .form-group { margin-bottom: 15px; }
        input[type="text"] { padding: 10px; width: 80%; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold; }
        button:hover { background: #0056b3; }
        .btn-end { background: #dc3545; width: 100%; margin-top: 20px; font-size: 16px; }
        .btn-end:hover { background: #c82333; }
        .history-item { border-bottom: 1px solid #eee; padding: 12px 0; }
        .player-list { list-style: none; padding: 0; text-align: left; margin: 15px auto; width: 80%; }
        .player-list li { background: rgba(255,255,255,0.1); margin-bottom: 5px; padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="main-content">
    <?php if (!$currentMatch): ?>
        <h2>Créer un nouveau match</h2>
        <form method="POST">
            <input type="hidden" name="action" value="start">
            <div class="form-group">
                <input type="text" name="club1" placeholder="Nom de l'équipe à domicile" required>
            </div>
            <div class="form-group">
                <input type="text" name="club2" placeholder="Nom de l'équipe à l'extérieur" required>
            </div>
            <button type="submit">Démarrer le match</button>
        </form>
    <?php else: ?>
        <h2>Match en cours</h2>
        <div class="scoreboard">
            <div class="team">
                <h3><?= htmlspecialchars($currentMatch['club1']) ?></h3>
                <form method="POST">
                    <input type="hidden" name="action" value="score">
                    <input type="hidden" name="match_id" value="<?= $currentMatch['id'] ?>">
                    <input type="hidden" name="team" value="1">
                    <input type="text" name="player_name" placeholder="Nom du buteur" required>
                    <br><br>
                    <button type="submit">+ Ajouter un but</button>
                </form>
                <ul class="player-list">
                    <?php if(!empty($scorers[1])) foreach($scorers[1] as $p): ?>
                        <li>⚽ <?= htmlspecialchars($p) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="score">
                <?= $currentMatch['score1'] ?> - <?= $currentMatch['score2'] ?>
            </div>

            <div class="team">
                <h3><?= htmlspecialchars($currentMatch['club2']) ?></h3>
                <form method="POST">
                    <input type="hidden" name="action" value="score">
                    <input type="hidden" name="match_id" value="<?= $currentMatch['id'] ?>">
                    <input type="hidden" name="team" value="2">
                    <input type="text" name="player_name" placeholder="Nom du buteur" required>
                    <br><br>
                    <button type="submit">+ Ajouter un but</button>
                </form>
                <ul class="player-list">
                    <?php if(!empty($scorers[2])) foreach($scorers[2] as $p): ?>
                        <li>⚽ <?= htmlspecialchars($p) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="end">
            <input type="hidden" name="match_id" value="<?= $currentMatch['id'] ?>">
            <button type="submit" class="btn-end">Terminer le match</button>
        </form>
    <?php endif; ?>
</div>

<div class="sidebar">
    <h2>Historique des matchs</h2>
    <?php if (empty($historyMatches)): ?>
        <p>Aucun match terminé.</p>
    <?php endif; ?>

    <?php foreach ($historyMatches as $m): ?>
        <div class="history-item">
            <strong><?= htmlspecialchars($m['club1']) ?></strong>
            <?= $m['score1'] ?> - <?= $m['score2'] ?>
            <strong><?= htmlspecialchars($m['club2']) ?></strong>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>