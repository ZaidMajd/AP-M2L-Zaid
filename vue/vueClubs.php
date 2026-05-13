<link rel="stylesheet" href="m2l.css">

<h2>Clubs de : <?= htmlspecialchars($ligueActive->getNomLigue()) ?></h2>

<?php if (!empty($clubs)): ?>
    <ul class="listClubs">
        <?php foreach ($clubs as $club): ?>
            <li>
                <strong><?= htmlspecialchars($club->getNomClub()) ?></strong><br>
                Adresse : <?= htmlspecialchars($club->getAdresseClub()) ?><br><br>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun club.</p>
<?php endif; ?>
