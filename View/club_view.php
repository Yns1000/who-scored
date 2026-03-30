<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Clubs</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #eaeaea; }
        .container { background: #ffffff; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .form-inline { display: inline-flex; gap: 10px; align-items: center; width: 100%; }
        button { cursor: pointer; padding: 5px 10px; }
        .btn-delete { background: red; color: white; border: none; border-radius: 3px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php">Retour au menu principal</a>
    <h2>Ajouter un Club</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="name" placeholder="Nom du club" required aria-label="Nom du club">
        <input type="text" name="city" placeholder="Ville" required aria-label="Ville du club">
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des Clubs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Informations (Nom & Ville)</th>
            <th>Actions</th>
        </tr>
        <?php if (!empty($clubs)): ?>
            <?php foreach ($clubs as $club): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$club['id']) ?></td>
                    <td>
                        <form method="POST" class="form-inline">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$club['id']) ?>">
                            <input type="text" name="name" value="<?= htmlspecialchars((string)$club['name']) ?>" required aria-label="Modifier le nom">
                            <input type="text" name="city" value="<?= htmlspecialchars((string)$club['city']) ?>" required aria-label="Modifier la ville">
                            <button type="submit">Modifier</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Supprimer ce club ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$club['id']) ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">Aucun club n'a été trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>