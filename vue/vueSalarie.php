<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche Salarié</title>
    <link rel="stylesheet" href="m2l.css"> <!-- Lien vers une feuille de style CSS -->
</head>
<body>
    <div class="conteneur">
        <header>
            <?php include 'haut.php'; ?>
        </header>

        <main>
            <h1>Informations du salarié</h1>

            <?php if (isset($salarie)) : ?>
                <table>
                    <tr>
                        <th>Nom</th>
                        <td><?= htmlspecialchars($salarie['nom']) ?></td>
                    </tr>
                    <tr>
                        <th>Prénom</th>
                        <td><?= htmlspecialchars($salarie['prenom']) ?></td>
                    </tr>
                    <tr>
                        <th>Poste</th>
                        <td><?= htmlspecialchars($salarie['typeUtilisateur']) ?></td>
                    </tr>
                </table>
            <?php else : ?>
                <p>Aucun salarié sélectionné.</p>
            <?php endif; ?>

            <a href="index.php?action=listerSalaries">Retour à la liste</a>
        </main>

        <footer>
            <?php include 'bas.php'; ?>
        </footer>
    </div>
</body>
</html>