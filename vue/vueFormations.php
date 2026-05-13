<div class="conteneur">
    <header>
        <?php include 'haut.php'; ?>
    </header>
    
    <main>
    <div class='gauche'>
        <div class='formFormation'>
            <?php 
            if ($_SESSION['identification']['typeUtilisateur'] === "ResponsableFormations") {
                echo $formulaireCreationFormation;
                if (!empty($errors)) {
                    echo '<div class="error-messages" style="color: red;">';
                    foreach ($errors as $error) {
                        echo '<p>' . htmlspecialchars($error) . '</p>';
                    }
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>

    <div class='droite'>

        <?php if (isset($editForm)) {
            echo "<h1>Modification de formation</h1>";
            echo "<br>";
            echo $editForm;
        }

        elseif (!empty($formulaires)) {
             echo "<h1>Les Formations</h1>";
            foreach ($formulaires as $form) {
                echo $form;
                echo "</br></br></br>";
            }
        } 
        ?>

        

        <h1>Demandes d'inscription</h1>
        <br>

        <?php if (isset($filterForm)): ?>
        <div class="filters-container">
        <h3>Filtrer les demandes</h3>
        <?= $filterForm ?>
        </div>
        <?php endif; ?>

        <br>

        <?php
        if (!empty($formDemandes)) {
            foreach ($formDemandes as $form) {
                echo $form;
                echo "</br></br></br>";
            }
        }
        ?>
    </div>
    </main>
</div>
