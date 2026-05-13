<?php

$isResponsable = ($_SESSION['identification']['typeUtilisateur'] === "ResponsableFormations");
$formationForm = new FormationForms();
$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['apply_filters'])) {
        
        $_SESSION['formation_filters'] = [
            'status' => $_POST['filter_status'] ?? null,
            'user' => $_POST['filter_user'] ?? null,
            'formation' => $_POST['filter_formation'] ?? null
        ];
    } elseif (isset($_POST['reset_filters'])) {
        unset($_SESSION['formation_filters']);
    }
}


// Création formation
if (isset($_POST['btnCreationFormation'])) {
    $errors = $formationForm->validateFormationInputs($_POST);
    
    if (empty($errors)) {
        FormationDAO::creerFormation(
            $_POST['intitule'],
            $_POST['descriptif'],
            $_POST['duree'],
            $_POST['ouverture'],
            $_POST['cloture'],
            $_POST['effectifMax']
        );
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

// Entrée mode édition
if (isset($_POST['btnModificationFormation'])) {
    try {
        $formation = FormationDAO::getFormationById($_POST['idFormation']);
        if ($formation) {
            $editForm = $formationForm->createFormationEditForm($formation);
            $enEdition = true;
        } else {
            $errors[] = "Formation introuvable";
        }
    } catch (Exception $e) {
        $errors[] = "Erreur lors du chargement de la formation: " . $e->getMessage();
    }
}

// Confirmation modification
if (isset($_POST['btnConfirmationFormation'])) {
    
    $currentFormation = FormationDAO::getFormationById($_POST['idFormation']);
    
    $errors = $formationForm->validateFormationInputs($_POST, true);
    
    if (empty($errors)) {
        try {
            
            $updatedFormation = new Formation(
                $_POST['idFormation'],
                $_POST['intitule'],
                $_POST['descriptif'],
                (int)$_POST['duree'],
                $_POST['ouverture'],
                $_POST['cloture'],
                (int)$_POST['effectifMax'],
                $currentFormation->getEffectifActuel() 
            );
            
            
            FormationDAO::modifierFormation(
                $updatedFormation->getIdForma(),
                $updatedFormation->getIntitule(),
                $updatedFormation->getDescriptif(),
                $updatedFormation->getDureeMinutes(),
                $updatedFormation->getDateOuvertureInscri(),
                $updatedFormation->getDateClotureInscri(),
                $updatedFormation->getEffectifMax()
            );
            
            header("Location: " . $_SERVER['PHP_SELF']); 
            exit;
        } catch (Exception $e) {
            $errors[] = "Erreur lors de la modification: " . $e->getMessage();
        }
    }
    
    
    $formation = new Formation(
        $_POST['idFormation'],
        $_POST['intitule'],
        $_POST['descriptif'],
        (int)$_POST['duree'],
        $_POST['ouverture'],
        $_POST['cloture'],
        (int)$_POST['effectifMax'],
        $currentFormation->getEffectifActuel() 
    );
    $editForm = $formationForm->createFormationEditForm($formation);
    $enEdition = true;
}

// Annulation modification
if (isset($_POST['btnAnnulerModificationFormation'])) {
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}


if (isset($_POST['btnInscriptionFormation'])) {
    try {
        DemandeInscriptionDAO::demanderInscription(
            $_SESSION['identification']['idUtilisateur'],
            $_POST['idFormation']
        );
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } catch (Exception $e) {
        $errors[] = "Erreur d'inscription: " . $e->getMessage();
    }
}


if (isset($_POST['btnSuppressionFormation'])) {
    try {
        FormationDAO::supprimerFormation($_POST['idFormation']);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } catch (Exception $e) {
        $errors[] = "Erreur de suppression: " . $e->getMessage();
    }
}


if (isset($_POST['btnAccepterDemande'])) {
    try {
        DemandeInscriptionDAO::accepterDemande(
            $_POST['idUtilisateur'],
            $_POST['idFormation']
        );
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } catch (Exception $e) {
        $errors[] = "Erreur d'acceptation: " . $e->getMessage();
    }
}


if (isset($_POST['btnRefuserDemande'])) {
    try {
        DemandeInscriptionDAO::refuserDemande(
            $_POST['idUtilisateur'],
            $_POST['idFormation']
        );
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } catch (Exception $e) {
        $errors[] = "Erreur de refus: " . $e->getMessage();
    }
}

$currentFilters = $_SESSION['formation_filters'] ?? [];


try {
    $formations = FormationDAO::getAllFormations();
    

    
    $formulaires = [];
    foreach ($formations as $formation) {
        if ($isResponsable == false  && FormationDAO::isFormationAvailable($formation)){
            $formulaires[] = $formationForm->createFormationViewForm($formation, false);
        }
        elseif($isResponsable == true){
        $formulaires[] = $formationForm->createFormationViewForm($formation, true);
        }
    }

    
    $formulaireCreationFormation = null;
    if ($isResponsable && !isset($enEdition)) {
        $formulaireCreationFormation = $formationForm->createFormationCreationForm();
    }

    // Récupération des demandes
    $demandes = $isResponsable ? DemandeInscriptionDAO::getAllDemandes() 
    : DemandeInscriptionDAO::getDemandesByUserId($_SESSION['identification']['idUtilisateur']);

     
    $users = [];
    $formationsList = [];
    if ($isResponsable) {
        foreach ($demandes as $demande) {
            $user = $demande->getUtilisateur();
            $users[$user->getidUtilisateur()] = $user->getNom().' '.$user->getPrenom();
            $formation = $demande->getFormation();
            $formationsList[$formation->getIdForma()] = $formation->getIntitule();
        }
    }

    
    $currentFilters = $_SESSION['demande_filters'] ?? [];
    $filteredDemandes = $filterManager->applyFilters($demandes, $currentFilters, $isResponsable);

    
    $filterForm = $filterManager->createDemandeFilterForm(
        $isResponsable,
        $users,
        $formationsList,
        $currentFilters
    );

    // Préparation des demandes filtrées
    $formDemandes = [];
    foreach ($filteredDemandes as $demande) {
        $formDemandes[] = $formationForm->createDemandeForm($demande, $isResponsable);
    }

} catch (Exception $e) {
    $errors[] = "Erreur lors du chargement: ".$e->getMessage();
}

require 'vue/vueFormations.php';