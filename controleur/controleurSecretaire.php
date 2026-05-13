<?php

require_once './modele/dao/ligueDAO.php';
require_once './modele/dao/clubDAO.php';
require_once './modele/dao/communeDAO.php';

class ControleurSecretaire {

    public function __construct() {

        // AJOUT LIGUE
        if (isset($_POST['ajouterLigue'])) {
            LigueDAO::ajouterLigue(
                $_POST['nomLigue'],
                $_POST['site'],
                $_POST['descriptif']
            );
        }

        // MODIFIER LIGUE
        if (isset($_POST['modifierLigue'])) {
            LigueDAO::modifierLigue(
                $_POST['idLigue'],
                $_POST['nomLigue'],
                $_POST['site'],
                $_POST['descriptif']
            );
        }

        // SUPPRIMER LIGUE
        if (isset($_GET['supprimerLigue'])) {
            LigueDAO::supprimerLigue($_GET['supprimerLigue']);
        }

        // AJOUT CLUB
        if (isset($_POST['ajouterClub'])) {
            ClubDAO::ajouterClub(
                $_POST['nomClub'],
                $_POST['adresseClub'],
                $_POST['idCommune'],
                $_POST['idLigue']
            );
        }

        // MODIFIER CLUB
        if (isset($_POST['modifierClub'])) {
            ClubDAO::modifierClub(
                $_POST['idClub'],
                $_POST['nomClub'],
                $_POST['adresseClub'],
                $_POST['idCommune'],
                $_POST['idLigue']
            );
        }

        // SUPPRIMER CLUB
        if (isset($_GET['supprimerClub'])) {
            ClubDAO::supprimerClub($_GET['supprimerClub']);
        }

        // DONNÉES
        $lesLigues = LigueDAO::lesLigues();
        $lesCommunes = CommuneDAO::lesCommunes();

        // VUE SIMPLE (PAS de haut/bas ici)
        require './vue/vueSecretaire.php';
    }
}

new ControleurSecretaire();
