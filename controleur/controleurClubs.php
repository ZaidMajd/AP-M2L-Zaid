<?php

/*****************************************************************************************************
 * Récupérer les clubs pour la ligue sélectionnée
 *****************************************************************************************************/
if (isset($_SESSION['ligue'])) {
    $idLigue = $_SESSION['ligue'];
    $clubs = ClubDAO::lesClubsParLigue($idLigue);
} else {
    $clubs = [];
}

require_once 'vue/vueClubs.php';