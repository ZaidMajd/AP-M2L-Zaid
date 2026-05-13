<?php

/*****************************************************************************************************
 * Instancier un objet contenant la liste des Ligues et le conserver dans une variable de session
 *****************************************************************************************************/
$_SESSION['listeLigues'] = new Ligues(LigueDAO::lesLigues());

	
/*****************************************************************************************************
 * Conserver dans une variable de session l'item actif du menu ligue
 *****************************************************************************************************/
if(isset($_GET['ligue'])){
	$_SESSION['ligue']= $_GET['ligue'];
}
else
{
	if(!isset($_SESSION['ligue'])){
		$_SESSION['ligue']="0";
	}
}


/*****************************************************************************************************
 * Créer un menu vertical à partir de la liste des ligues
 *****************************************************************************************************/
$menuLigue = new Menu("menuLigue");


foreach ($_SESSION['listeLigues']->getLigues() as $uneLigue){
	$menuLigue->ajouterComposant($menuLigue->creerItemLien($uneLigue->getNomLigue() ,$uneLigue->getIdLigue()));
}

$leMenuLigues = $menuLigue->creerMenuLigue($_SESSION['ligue']);


/*****************************************************************************************************
 * Récupérer la ligue sélectionnée ou la première si pas de sélection
 *****************************************************************************************************/
$ligueActive = $_SESSION['listeLigues']->chercheLigue($_SESSION['ligue'] ?? null);

if ($ligueActive === null) {
    $liste = $_SESSION['listeLigues']->getLigues();
    if (!empty($liste)) {
        $ligueActive = $liste[0];
        $_SESSION['ligue'] = $ligueActive->getIdLigue();
    }
}


require_once 'vue/vueLigues.php';