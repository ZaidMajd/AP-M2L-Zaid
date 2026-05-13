<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (isset($_GET['m2lMP'])) {
    $_SESSION['m2lMP'] = $_GET['m2lMP'];
} elseif (isset($_POST['submitConnex'])) {
    $_SESSION['m2lMP'] = "connexion";
} elseif (isset($_GET['ligue']) || isset($_GET['club']) || isset($_GET['action'])) {
    $_SESSION['m2lMP'] = $_SESSION['m2lMP'] ?? "ligues";
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && empty($_GET)) {
    $_SESSION['m2lMP'] = "accueil";
} elseif (!isset($_SESSION['m2lMP'])) {
    $_SESSION['m2lMP'] = "accueil";
}


$messageErreurConnexion = null;

if (isset($_POST['submitConnex'])) {
    // Récupérer le login et le mot de passe fournis par l'utilisateur
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];

    // Créer une instance d'Utilisateur pour vérifier les informations
    $utilisateur = new Utilisateur('', '', '', $login, $mdp, '', '', '', '');

    // Utilisation de la classe UtilisateurDAO pour vérifier l'utilisateur
    $_SESSION['identification'] = UtilisateurDAO::verification($utilisateur);

    // Si l'utilisateur n'est pas trouvé dans la base de données
    if (!$_SESSION['identification']) {
        $messageErreurConnexion = "Mot de passe ou login incorrect !";
    } else {
        // On se dirige vers la page selon le type de l'utilisateur.
        $_SESSION['m2lMP'] = $_SESSION['identification']['typeUtilisateur'];
    }
}

// Création du menu principal
$m2lMP = new Menu("m2lMP");

$m2lMP->ajouterComposant($m2lMP->creerItemLien("accueil", "Accueil"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("services", "Services"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("locaux", "Locaux"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("ligues", "Ligues"));

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['identification']) || !$_SESSION['identification']) {
    $m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se connecter"));
} else {

    // Vérification du type d'utilisateur et ajout d'éléments spécifiques au menu
    if ($_SESSION['identification']['typeUtilisateur'] === "Salarie" || $_SESSION['identification']['typeUtilisateur'] === "Secretaire") {

        $m2lMP->ajouterComposant($m2lMP->creerItemLien("salarie", "Salarie"));
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("Formations", "Formations"));

    } elseif ($_SESSION['identification']['typeUtilisateur'] === "Benevole") {

        $m2lMP->ajouterComposant($m2lMP->creerItemLien("benevole", "Benevole"));
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("Formations", "Formations"));

    } elseif ($_SESSION['identification']['typeUtilisateur'] === "ResponsableFormations") {
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("Formations", "Formations"));

    } elseif ($_SESSION['identification']['typeUtilisateur'] === "ResponsableRH") {
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("rh", "Responsable RH"));
    }

    $m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se déconnecter"));
}

// Création du menu principal à partir de la session
$menuPrincipalM2L = $m2lMP->creerMenu($_SESSION['m2lMP'], 'm2lMP');

// Inclure le fichier de contrôle en fonction de la clé 'm2lMP'
include_once Dispatcher::dispatch($_SESSION['m2lMP']);
