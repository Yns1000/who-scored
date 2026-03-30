<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Matchs</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; flex-direction: column; margin: 0; padding: 20px; background: #eaeaea; }
        .content-wrapper { display: flex; width: 100%; margin-top: 20px; gap: 20px; }
        .main-content { flex: 2; padding: 20px; background: #ffffff; border-radius: 8px; }
        .sidebar { flex: 1; padding: 20px; background: #ffffff; border-radius: 8px; height: fit-content; }
        .scoreboard { display: flex; justify-content: space-between; align-items: flex-start; background: #333; color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .team { flex: 1; text-align: center; }
        .score { font-size: 60px; font-weight: bold; padding: 0 30px; margin-top: 20px; }
        .form-group { margin-bottom: 15px; }
        select, input[type="text"], input[type="number"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        select { width: 80%; }
        button { padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold; }
        button:hover { background: #0056b3; }
        .btn-end { background: #dc3545; width: 100%; margin-top: 20px; font-size: 16px; }
        .btn-delete-small { background: red; padding: 2px 6px; font-size: 12px; border-radius: 3px; }
        .history-item { border-bottom: 1px solid #eee; padding: 15px 0; display: flex; flex-direction: column; gap: 10px; }
        .history-item select { width: 100px; }
        .history-item input[type="number"] { width: 40px; text-align: center; }
        .player-list { list-style: none; padding: 0; text-align: left; margin: 15px auto; width: 80%; }
        .player-list li { background: rgba(255,255,255,0.1); margin-bottom: 5px; padding: 5px 10px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<a href="index.php">Retour au menu principal</a>

<div class="content-wrapper">
    <div class="main-content">
        <?php if (empty($currentMatch)): ?>
            <h2>Créer un nouveau match</h2>
            <form method="POST">
                <input type="hidden" name="action" value="start">
                <div class="form-group">
                    <select name="club1_id" required aria-label="Équipe à domicile">
                        <option value="">Sélectionnez l'équipe à domicile</option>
                        <?php if(!empty($allClubs)) foreach($allClubs as $c): ?>
                            <option value="<?= htmlspecialchars((string)$c['id']) ?>"><?= htmlspecialchars((string)$c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <select name="club2_id" required aria-label="Équipe à l'extérieur">
                        <option value="">Sélectionnez l'équipe à l'extérieur</option>
                        <?php if(!empty($allClubs)) foreach($allClubs as $c): ?>
                            <option value="<?= htmlspecialchars((string)$c['id']) ?>"><?= htmlspecialchars((string)$c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit">Démarrer le match</button>
            </form>
        <?php else: ?>
            <h2>Match en cours</h2>
            <div class="scoreboard">
                <div class="team">
                    <h3><?= htmlspecialchars((string)$currentMatch['club1_name']) ?></h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="score">
                        <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$currentMatch['id']) ?>">
                        <input type="hidden" name="team" value="1">
                        <select name="player_id" required aria-label="Nom du buteur">
                            <option value="">Sélectionner un joueur</option>
                            <?php if(!empty($allPlayers)) foreach($allPlayers as $p): ?>
                                <?php if($p['club_id'] == $currentMatch['club1_id']): ?>
                                    <option value="<?= htmlspecialchars((string)$p['id']) ?>"><?= htmlspecialchars((string)$p['full_name']) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <br><br>
                        <button type="submit">+ Ajouter un but</button>
                    </form>
                    <ul class="player-list">
                        <?php if(!empty($scorers[1])) foreach($scorers[1] as $p): ?>
                            <li>
                                <span>⚽ <?= htmlspecialchars((string)$p['player_name']) ?></span>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="action" value="delete_scorer">
                                    <input type="hidden" name="scorer_id" value="<?= htmlspecialchars((string)$p['id']) ?>">
                                    <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$currentMatch['id']) ?>">
                                    <input type="hidden" name="team_side" value="1">
                                    <button type="submit" class="btn-delete-small">X</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="score">
                    <?= htmlspecialchars((string)$currentMatch['score1']) ?> - <?= htmlspecialchars((string)$currentMatch['score2']) ?>
                </div>

                <div class="team">
                    <h3><?= htmlspecialchars((string)$currentMatch['club2_name']) ?></h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="score">
                        <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$currentMatch['id']) ?>">
                        <input type="hidden" name="team" value="2">
                        <select name="player_id" required aria-label="Nom du buteur">
                            <option value="">Sélectionner un joueur</option>
                            <?php if(!empty($allPlayers)) foreach($allPlayers as $p): ?>
                                <?php if($p['club_id'] == $currentMatch['club2_id']): ?>
                                    <option value="<?= htmlspecialchars((string)$p['id']) ?>"><?= htmlspecialchars((string)$p['full_name']) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <br><br>
                        <button type="submit">+ Ajouter un but</button>
                    </form>
                    <ul class="player-list">
                        <?php if(!empty($scorers[2])) foreach($scorers[2] as $p): ?>
                            <li>
                                <span>⚽ <?= htmlspecialchars((string)$p['player_name']) ?></span>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="action" value="delete_scorer">
                                    <input type="hidden" name="scorer_id" value="<?= htmlspecialchars((string)$p['id']) ?>">
                                    <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$currentMatch['id']) ?>">
                                    <input type="hidden" name="team_side" value="2">
                                    <button type="submit" class="btn-delete-small">X</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="end">
                <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$currentMatch['id']) ?>">
                <button type="submit" class="btn-end">Terminer le match</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="sidebar">
        <h2>Historique</h2>
        <?php if (empty($historyMatches)): ?>
            <p>Aucun match terminé.</p>
        <?php endif; ?>

        <?php if(!empty($historyMatches)) foreach ($historyMatches as $m): ?>
            <div class="history-item">
                <form method="POST" style="display:flex; justify-content: space-between; align-items: center;">
                    <input type="hidden" name="action" value="update_match">
                    <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$m['id']) ?>">

                    <select name="club1_id" required aria-label="Club 1">
                        <?php foreach($allClubs as $c): ?>
                            <option value="<?= htmlspecialchars((string)$c['id']) ?>" <?= $c['id'] == $m['club1_id'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input type="number" name="score1" value="<?= htmlspecialchars((string)$m['score1']) ?>" required aria-label="Score 1">
                    <span>-</span>
                    <input type="number" name="score2" value="<?= htmlspecialchars((string)$m['score2']) ?>" required aria-label="Score 2">

                    <select name="club2_id" required aria-label="Club 2">
                        <?php foreach($allClubs as $c): ?>
                            <option value="<?= htmlspecialchars((string)$c['id']) ?>" <?= $c['id'] == $m['club2_id'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" style="padding: 5px; margin-left: 5px;">💾</button>
                </form>

                <form method="POST" onsubmit="return confirm('Supprimer ce match de l\'historique ?');">
                    <input type="hidden" name="action" value="delete_match">
                    <input type="hidden" name="match_id" value="<?= htmlspecialchars((string)$m['id']) ?>">
                    <button type="submit" style="background: red; width: 100%; padding: 5px;">Supprimer le match</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>