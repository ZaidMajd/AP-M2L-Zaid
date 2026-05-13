<?php
class FormationForms {
    public static function createFormationCreationForm() {
        $form = new Formulaire('POST', '', 'formation', 'formation');
        $form->ajouterComposantLigne($form->creerLabelClasse('Ajouter une formation', 'intitule'));
        $form->ajouterComposantTab();
        $form->ajouterComposantLigne($form->creerLabel('Intitulé: '));
        $form->ajouterComposantLigne($form->creerInputTexte('intitule', 'intitule', '', 1, '', '' ));
        $form->ajouterComposantTab();

        $form->ajouterComposantLigne($form->creerLabel('Descriptif: '));
        $form->ajouterComposantLigne($form->creerInputTexte('descriptif', 'descriptif', '', 1, '', '' ));
        $form->ajouterComposantTab();-

        $form->ajouterComposantLigne($form->creerLabel('Durée (en minutes): '));
        $form->ajouterComposantLigne($form->creerInputTexte('duree', 'duree', '', 1, '', '' ));
        $form->ajouterComposantTab();

        $form->ajouterComposantLigne($form->creerLabel('Ouverture: '));
        $form->ajouterComposantLigne($form->creerInputTexte('ouverture', 'ouverture', '', 1, 'AAAA-mm-jj', '' ));
        $form->ajouterComposantTab();

        $form->ajouterComposantLigne($form->creerLabel('Clôture: '));
        $form->ajouterComposantLigne($form->creerInputTexte('cloture', 'cloture', '', 1, 'AAAA-mm-jj', '' ));
        $form->ajouterComposantTab();

        $form->ajouterComposantLigne($form->creerLabel('Places disponibles: '));
        $form->ajouterComposantLigne($form->creerInputTexte('effectifMax', 'effectifMax', '', 1, '', '' ));
        $form->ajouterComposantTab();
        $form->ajouterComposantLigne($form->creerInputSubmit('btnCreationFormation', 'btnCreationFormation', 'Créer formation'));
        $form->ajouterComposantTab();

        return $form->creerFormulaire();
    }

   public static function createFormationEditForm(Formation $formation) {
    $form = new Formulaire('POST', '', 'formation', 'formation');
    $idFormation = $formation->getIdForma();

    
    $form->ajouterComposantLigne($form->creerInputHidden('idFormation', $idFormation));
    $form->ajouterComposantTab();

    
    $form->ajouterComposantLigne($form->creerInputTexte('intitule', 'intitule', $formation->getIntitule(), 0, '', ''));
    $form->ajouterComposantTab();
    
    
    $form->ajouterComposantLigne($form->creerLabel('Descriptif: '));
    $form->ajouterComposantLigne($form->creerInputTexte('descriptif', 'descriptif', $formation->getDescriptif(), 0, '', ''));
    $form->ajouterComposantTab();
    
    
    $form->ajouterComposantLigne($form->creerLabel('Durée (minutes): '));
    $form->ajouterComposantLigne($form->creerInputTexte('duree', 'duree', $formation->getDureeMinutes(), 0, '', ''));
    $form->ajouterComposantTab();

    
    $form->ajouterComposantLigne($form->creerLabel('Ouverture: '));
    $form->ajouterComposantLigne($form->creerInputTexte('ouverture', 'ouverture', $formation->getDateOuvertureInscription(), 0, 'AAAA-MM-JJ', ''));
    $form->ajouterComposantLigne($form->creerLabel(' '));
    $form->ajouterComposantTab();

    $form->ajouterComposantLigne($form->creerLabel('Clôture: '));
    $form->ajouterComposantLigne($form->creerInputTexte('cloture', 'cloture', $formation->getDateClotureInscription(), 0, 'AAAA-MM-JJ', ''));
    $form->ajouterComposantLigne($form->creerLabel(' '));
    $form->ajouterComposantTab();

    
    $form->ajouterComposantLigne($form->creerLabel($formation->getEffectifActuel()));
    $form->ajouterComposantLigne($form->creerLabel(' / '));
    $form->ajouterComposantLigne($form->creerInputTexte('effectifMax', 'effectifMax', $formation->getEffectifMax(), 0, '', ''));
    $form->ajouterComposantLigne($form->creerLabel(' inscriptions'));
    $form->ajouterComposantTab();


    
    $form->ajouterComposantLigne($form->creerInputSubmit('btnConfirmationFormation', 'btnConfirmationFormation', 'Confirmer'));
    $form->ajouterComposantLigne($form->creerInputSubmit('btnAnnulerModificationFormation', 'btnAnnulerModificationFormation', 'Annuler'));
    $form->ajouterComposantTab();

    return $form->creerFormulaire();
}


    public static function createFormationViewForm(Formation $formation, $isResponsable) {
        $form = new Formulaire('POST', '', 'formation', 'formation');
        $idFormation = $formation->getIdForma();

        $form->ajouterComposantLigne($form->creerInputHidden('idFormation', $idFormation));
        $form->ajouterComposantTab();

        $form->ajouterComposantLigne($form->creerLabelClasse($formation->getIntitule(), "intitule"));
        $form->ajouterComposantTab();
        
        $form->ajouterComposantLigne($form->creerLabel('Descriptif: '));
        $form->ajouterComposantLigne($form->creerLabel($formation->getDescriptif()));
        $form->ajouterComposantTab();
        
        $form->ajouterComposantLigne($form->creerLabel('Durée: '));
        $form->ajouterComposantLigne($form->creerLabel(round($formation->getDureeMinutes() / 60, 1) . ' heures'));
        $form->ajouterComposantTab();
    
        $form->ajouterComposantLigne($form->creerLabel('Ouverture: '));
        $form->ajouterComposantLigne($form->creerLabel($formation->getDateOuvertureInscription()));
        $form->ajouterComposantLigne($form->creerLabel(' '));
        
        $form->ajouterComposantLigne($form->creerLabel(' Clôture: '));
        $form->ajouterComposantLigne($form->creerLabel($formation->getDateClotureInscription()));
        $form->ajouterComposantLigne($form->creerLabel(' '));
        $form->ajouterComposantTab();
    
        $form->ajouterComposantLigne($form->creerLabel($formation->getEffectifActuel()));
        $form->ajouterComposantLigne($form->creerLabel('/'));
        $form->ajouterComposantLigne($form->creerLabel($formation->getEffectifMax()));
        $form->ajouterComposantLigne($form->creerLabel(' inscriptions'));
    
        $form->ajouterComposantTab();
        
        if ($isResponsable) {
            $form->ajouterComposantLigne($form->creerInputSubmit('btnModificationFormation', 'btnModificationFormation', 'Modifier'));
            $form->ajouterComposantLigne($form->creerInputSubmit('btnSuppressionFormation', 'btnSuppressionFormation', 'Supprimer'));
        } else {
            if (UtilisateurDAO::hasPendingOrAcceptedDemand($_SESSION['identification']['idUser'], $idFormation)) {
                $form->ajouterComposantLigne($form->creerLabel('Votre demande est en attente ou validée'));
            }elseif (UtilisateurDAO::hasRejectedDemand($_SESSION['identification']['idUser'], $idFormation)) {
                $form->ajouterComposantLigne($form->creerLabel('Votre demande a été rejetée'));
                
            }else{
                $form->ajouterComposantLigne($form->creerInputSubmit('btnInscriptionFormation', 'btnInscriptionFormation', 'Inscription'));
            }
        }
        
        $form->ajouterComposantTab();

        return $form->creerFormulaire();
    }

   public static function createDemandeForm(DemandeInscription $demande, $isResponsable) {
    
    $debugInfo = sprintf(
        "<!-- Debug: isResponsable=%s, etatDemande=%d, userType=%s -->",
        $isResponsable ? 'true' : 'false',
        $demande->getEtatDemande(),
        $demande->getUtilisateur()->getTypeUser()
    );
    
    $form = new Formulaire('POST', '', 'demande', 'demande');
    
    
    $form->ajouterComposantLigne($debugInfo);
    
    $form->ajouterComposantLigne($form->creerInputHidden('idUser', $demande->getUtilisateur()->getIdUser()));
    $form->ajouterComposantLigne($form->creerInputHidden('idFormation', $demande->getFormation()->getIdForma()));
    $form->ajouterComposantTab();
    
    $form->ajouterComposantLigne($form->creerLabel('Formation: '));
    $form->ajouterComposantLigne($form->creerLabel($demande->getFormation()->getIntitule()));
    $form->ajouterComposantTab();

    if ($isResponsable) {
        $form->ajouterComposantLigne($form->creerLabel($demande->getUtilisateur()->getTypeUser() . ': '));
        $form->ajouterComposantLigne($form->creerLabel($demande->getUtilisateur()->getNom() . ' ' . $demande->getUtilisateur()->getPrenom()));
        $form->ajouterComposantTab();
    }

    $etatDemande = self::getEtatDemandeText($demande->getEtatDemande());
    $form->ajouterComposantLigne($form->creerLabel($etatDemande));
    $form->ajouterComposantTab();

    
    if ($isResponsable && (int)$demande->getEtatDemande() === 0) {
        $form->ajouterComposantLigne($form->creerInputSubmit('btnAccepterDemande', 'btnAccepterDemande', 'Accepter'));
        $form->ajouterComposantLigne($form->creerInputSubmit('btnRefuserDemande', 'btnRefuserDemande', 'Refuser'));
        $form->ajouterComposantTab();
    }

    return $form->creerFormulaire();
}

    public static function getEtatDemandeText($etat) {
        switch ($etat) {
            case '0': return "En attente";
            case '1': return "Refusée";
            case '2': return "Validée";
            default: return "N/A";
        }
    }

    public function validateFormationInputs($data, $isEdit = false) {
    $errors = [];
    
    
    if (empty($data['intitule'])) $errors[] = "Le titre est obligatoire";
    if (empty($data['duree'])) $errors[] = "La durée est obligatoire";
    if (empty($data['effectifMax'])) $errors[] = "La capacité est obligatoire";
    
    
    if (!is_numeric($data['duree']) || $data['duree'] <= 0) {
        $errors[] = "La durée doit être un nombre positif";
    }
    
    
    if (!is_numeric($data['effectifMax']) || $data['effectifMax'] <= 0) {
        $errors[] = "La capacité doit être un nombre positif";
    }
    
    
    $today = new DateTime();
    $ouverture = DateTime::createFromFormat('Y-m-d', $data['ouverture']);
    $cloture = DateTime::createFromFormat('Y-m-d', $data['cloture']);
    
    if (!$ouverture || !$cloture) {
        $errors[] = "Format de date invalide (utilisez AAAA-MM-JJ)";
    } elseif ($cloture < $ouverture) {
        $errors[] = "La date de clôture doit être après la date d'ouverture";
    }
    
    
    if ($isEdit) {
        try {
            $formation = FormationDAO::getFormationById($data['idFormation']);
            
            if ($data['effectifMax'] < $formation->getEffectifActuel()) {
                $errors[] = "La capacité ne peut pas être inférieure au nombre actuel de participants (" 
                        . $formation->getEffectifActuel() . ")";
            }
            
            if ($formation->getDateOuvertureInscri() != $data['ouverture'] && $today > $ouverture) {
                $errors[] = "Impossible de modifier la date d'ouverture après le début de la formation";
            }
        } catch (Exception $e) {
            $errors[] = "Erreur lors de la validation: " . $e->getMessage();
        }
    }
    
    return $errors;
}

}