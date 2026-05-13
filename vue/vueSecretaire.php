<div class="conteneur">
    <header>
        <?php include 'haut.php'; ?>
    </header>

    <link rel="stylesheet" href="styles/m2l.css">

    <main>


        <h1>Gestion des ligues et clubs</h1>

        <hr>

        <h2>Ajouter une ligue</h2>

        <form method="post">

            <p>
                <input type="text"
                    name="nomLigue"
                    placeholder="Nom de la ligue"
                    required>
            </p>

            <p>
                <input type="text"
                    name="site"
                    placeholder="Site web">
            </p>

            <p>
                <textarea name="descriptif"
                        placeholder="Descriptif"></textarea>
            </p>

            <p>
                <button type="submit" name="ajouterLigue">
                    Ajouter la ligue
                </button>
            </p>

        </form>

        <hr>

        <h2>Liste des ligues</h2>

        <?php

        foreach($lesLigues as $ligue){

        ?>

            <div style="border:1px solid black;
                        padding:15px;
                        margin-bottom:20px;">

                <h3>
                    <?= $ligue->getNomLigue() ?>
                </h3>

                <!-- MODIFICATION LIGUE -->

                <form method="post">

                    <input type="hidden"
                        name="idLigue"
                        value="<?= $ligue->getIdLigue() ?>">

                    <p>
                        <input type="text"
                            name="nomLigue"
                            value="<?= $ligue->getNomLigue() ?>">
                    </p>

                    <p>
                        <input type="text"
                            name="site"
                            value="<?= $ligue->getSite() ?>">
                    </p>

                    <p>
                        <textarea name="descriptif"><?= $ligue->getDescriptif() ?></textarea>
                    </p>

                    <button type="submit" name="modifierLigue">
                        Modifier
                    </button>

                    <a href="index.php?m2lMP=Secretaire&supprimerLigue=<?= $ligue->getIdLigue() ?>"
                    onclick="return confirm('Supprimer cette ligue ?')">
                        Supprimer
                    </a>

                </form>

                <hr>

                <h4>Clubs de la ligue</h4>

                <?php

                $clubs = ClubDAO::lesClubsParLigue($ligue->getIdLigue());

                if(empty($clubs)){

                    echo "<p>Aucun club</p>";
                }

                foreach($clubs as $club){

                ?>

                    <div style="margin-left:20px;
                                margin-bottom:15px;
                                border:1px solid #ccc;
                                padding:10px;">

                        <form method="post">

                            <input type="hidden"
                                name="idClub"
                                value="<?= $club->getIdClub() ?>">

                            <input type="hidden"
                                name="idLigue"
                                value="<?= $ligue->getIdLigue() ?>">

                            <p>
                                <input type="text"
                                    name="nomClub"
                                    value="<?= $club->getNomClub() ?>">
                            </p>

                            <p>
                                <input type="text"
                                    name="adresseClub"
                                    value="<?= $club->getAdresseClub() ?>">
                            </p>

                            <p>
                                <select name="idCommune" required>
                                    <?php foreach($lesCommunes as $commune){ ?>
                                        <option value="<?= $commune['idCommune'] ?>"
                                            <?= $club->getIdCommune() == $commune['idCommune'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($commune['nomCommune'] . ' (' . $commune['codePostal'] . ')') ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </p>

                            <button type="submit" name="modifierClub">
                                Modifier le club
                            </button>

                            <a href="index.php?m2lMP=Secretaire&supprimerClub=<?= $club->getIdClub() ?>"
                            onclick="return confirm('Supprimer ce club ?')">
                                Supprimer
                            </a>

                        </form>

                    </div>

                <?php

                }

                ?>

                <h4>Ajouter un club</h4>

                <form method="post">

                    <input type="hidden"
                        name="idLigue"
                        value="<?= $ligue->getIdLigue() ?>">

                    <p>
                        <input type="text"
                            name="nomClub"
                            placeholder="Nom du club"
                            required>
                    </p>

                    <p>
                        <input type="text"
                            name="adresseClub"
                            placeholder="Adresse">
                    </p>

                    <p>
                        <select name="idCommune" required>
                            <option value="">Choisir une commune</option>
                            <?php foreach($lesCommunes as $commune){ ?>
                                <option value="<?= $commune['idCommune'] ?>">
                                    <?= htmlspecialchars($commune['nomCommune'] . ' (' . $commune['codePostal'] . ')') ?>
                                </option>
                            <?php } ?>
                        </select>
                    </p>

                    <button type="submit" name="ajouterClub">
                        Ajouter le club
                    </button>

                </form>

            </div>

        <?php

        }

        ?>
    </main>

    <footer>
        <?php include 'bas.php'; ?>
    </footer>
</div>
