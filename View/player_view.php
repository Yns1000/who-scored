<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Joueurs</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #eaeaea; }
        .container { background: #ffffff; padding: 20px; border-radius: 8px; max-width: 1000px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .form-inline { display: inline-flex; gap: 10px; align-items: center; width: 100%; }
        button { cursor: pointer; padding: 5px 10px; }
        .btn-delete { background: red; color: white; border: none; border-radius: 3px; }
        select, input { padding: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php">Retour au menu principal</a>
    <h2>Ajouter un Joueur</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <select name="club_id" required aria-label="Sélectionner le club">
            <option value="">-- Choisir un club --</option>
            <?php if (!empty($clubs)): ?>
                <?php foreach ($clubs as $club): ?>
                    <option value="<?= htmlspecialchars((string)$club['id']) ?>"><?= htmlspecialchars((string)$club['name']) ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <input type="text" name="full_name" placeholder="Nom complet" required aria-label="Nom complet">
        <input type="number" name="number" placeholder="Numéro de maillot" required aria-label="Numéro de maillot">
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des Joueurs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Informations (Club, Nom, Numéro)</th>
            <th>Actions</th>
        </tr>
        <?php if (!empty($players)): ?>
            <?php foreach ($players as $player): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$player['id']) ?></td>
                    <td>
                        <form method="POST" class="form-inline">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$player['id']) ?>">
                            <select name="club_id" required aria-label="Modifier le club">
                                <?php if (!empty($clubs)): ?>
                                    <?php foreach ($clubs as $club): ?>
                                        <option value="<?= htmlspecialchars((string)$club['id']) ?>" <?= $club['id'] == $player['club_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars((string)$club['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="text" name="full_name" value="<?= htmlspecialchars((string)$player['full_name']) ?>" required aria-label="Modifier le nom">
                            <input type="number" name="number" value="<?= htmlspecialchars((string)$player['number']) ?>" required aria-label="Modifier le numéro">
                            <button type="submit">Modifier</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Supprimer ce joueur ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$player['id']) ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">Aucun joueur n'a été trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>