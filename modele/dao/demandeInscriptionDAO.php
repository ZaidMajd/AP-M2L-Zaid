<?php 
class DemandeInscriptionDAO{
    
    public static function demanderInscription($unIdUtilisateur, $unidFormation){

        
        $requetePrepa = DBConnex::getInstance()->prepare("
            INSERT INTO demandeInscription (idUtilisateur, idFormation, codeEtat)
            VALUES (:user, :forma, '0')
        ");

        $requetePrepa->bindParam(":user", $unIdUtilisateur);
        $requetePrepa->bindParam(":forma", $unidFormation);

        
        $requetePrepa->execute();

    }
    
    public static function getAllDemandes() {
        $requetePrepa = DBConnex::getInstance()->prepare("
            SELECT I.idUtilisateur, I.idFormation, I.codeEtat, 
                   U.nom AS nomUtilisateur, 
                   U.prenom AS prenomUtilisateur,
                   U.login AS login,
                   U.mdp AS mdp,
                   U.typeUtilisateur AS typeUtilisateur,
                   U.idLigue AS idLigue,
                   U.idClub AS idClub,
                   F.intitule AS intituleFormation,
                   F.descriptif AS descriptifFormation,
                   F.duree AS dureeFormation,
                   F.dateOuvertInscriptions AS dateOuvertureInscri,
                   F.dateClotureInscriptions AS dateClotureInscri,
                   F.effectifActuel AS effectifActuel,
                   F.effectifMax AS effectifMax
            FROM demandeInscription AS I
            JOIN utilisateur AS U ON U.idUtilisateur = I.idUtilisateur
            JOIN formation AS F ON I.idFormation = F.idFormation
        ");
    
        $requetePrepa->execute();
    
        $demandes = [];
    
        while ($row = $requetePrepa->fetch(PDO::FETCH_ASSOC)) {
            
            $idUtilisateur = isset($row['idUtilisateur']) ? $row['idUtilisateur'] : null;
            $nomUtilisateur = isset($row['nomUtilisateur']) ? $row['nomUtilisateur'] : '';
            $prenomUtilisateur = isset($row['prenomUtilisateur']) ? $row['prenomUtilisateur'] : '';
            $login = '';
            $mdp = '';
            $typeUtilisateur = isset($row['typeUtilisateur']) ? $row['typeUtilisateur'] : '';
            $idLigue = isset($row['idLigue']) ? $row['idLigue'] : '';
            $idClub = isset($row['idClub']) ? $row['idClub'] : '';
    
            $idFormation = isset($row['idFormation']) ? $row['idFormation'] : null;
            $intituleFormation = isset($row['intituleFormation']) ? $row['intituleFormation'] : '';
            $descriptifFormation = isset($row['descriptifFormation']) ? $row['descriptifFormation'] : '';
            $dureeFormation = isset($row['dureeFormation']) ? $row['dureeFormation'] : '';
            $dateOuvertureInscription = isset($row['dateOuvertureInscri']) ? $row['dateOuvertureInscri'] : '';
            $dateClotureInscription = isset($row['dateClotureInscri']) ? $row['dateClotureInscri'] : '';
            $effectifActuel = isset($row['effectifActuel']) ? $row['effectifActuel'] : 0;
            $effectifMax = isset($row['effectifMax']) ? $row['effectifMax'] : 0;
    
            $codeEtat = isset($row['codeEtat']) ? (int)$row['codeEtat'] : 0;
            
    
            
            $utilisateur = new Utilisateur(
                $idUtilisateur,
                $nomUtilisateur,
                $prenomUtilisateur,
                $login,
                $mdp,
                $typeUtilisateur,
                $idLigue,
                $idClub
            );
    
            
            $formation = new Formation(
                $idFormation,
                $intituleFormation,
                $descriptifFormation,
                $dureeFormation,
                $dateOuvertureInscri,
                $dateClotureInscri,
                $effectifActuel,
                $effectifMax
            );
    
            
            $demande = new DemandeInscription(
                $utilisateur,
                $formation,
                $codeEtat
            );
    
            $demandes[] = $demande;
        }
    
        return $demandes;
    }
    


    public static function getDemandesByUserId($idUtilisateur) {
        $requetePrepa = DBConnex::getInstance()->prepare("
            SELECT I.idUtilisateur, I.idFormation, I.codeEtat, U.prenom, U.nom, U.login, 
            U.mdp, U.typeUtilisateur, U.idLigue, U.idClub, U.idFonct, F.intitule, 
            F.descriptif, F.duree, F.dateOuvertInscriptions, F.dateClotureInscriptions, 
            F.effectifActuel, F.effectifMax
            FROM demandeInscription AS I
            JOIN utilisateur AS U ON U.idUtilisateur = I.idUtilisateur
            JOIN formation AS F ON F.idFormation = I.idFormation
            WHERE I.idUtilisateur = :user
        ");
    
        $requetePrepa->bindParam(":user", $idUtilisateur);
        $requetePrepa->execute();
    
        $demandes = [];
    
        while ($row = $requetePrepa->fetch(PDO::FETCH_ASSOC)) {
            
            $utilisateur = new Utilisateur(
                $row['idUtilisateur'],
                $row['nom'],
                $row['prenom'],
                $row['login'],
                $row['mdp'],
                $row['typeUtilisateur'],
                $row['idLigue'],
                $row['idClub'],
                $row['idFonct']
            );
    
            
            $formation = new Formation(
                $row['idFormation'],
                $row['intitule'],
                $row['descriptif'],
                $row['duree'],
                $row['dateOuvertInscriptions'],
                $row['dateClotureInscriptions'],
                $row['effectifActuel'],
                $row['effectifMax']
            );
    
            
            $demande = new DemandeInscription(
                $utilisateur,   
                $formation,     
                $row['codecodeEtat']    
            );
    
            $demandes[] = $demande;
        }
    
        return $demandes;
    }

    public static function accepterDemande($userId, $formationId) {
        
        $db = DBConnex::getInstance();
        $db->beginTransaction();
        
        try {
            
            $requetePrepa = $db->prepare(
                "UPDATE demandeInscription 
                 SET codecodeEtat = '2' 
                 WHERE idUtilisateur = :user 
                 AND idFormation = :formation"
            );
            $requetePrepa->bindParam(":user", $userId);
            $requetePrepa->bindParam(":formation", $formationId);
            $requetePrepa->execute();
    
            
            $requeteUpdateEffectif = $db->prepare(
                "UPDATE formation 
                 SET effectifActuel = effectifActuel + 1 
                 WHERE idFormation = :formation"
            );
            $requeteUpdateEffectif->bindParam(":formation", $formationId);
            $requeteUpdateEffectif->execute();
            
            
            $db->commit();
        } catch (Exception $e) {
            
            $db->rollBack();
            throw $e; 
        }
    }
    
    public static function refuserDemande($userId, $formationId) {
         try {
            $requetePrepa = DBConnex::getInstance()->prepare("UPDATE demandeInscription 
             SET codeEtat = '1' 
             WHERE idUtilisateur = :user 
             AND idFormation = :formation");
    
            $requetePrepa->bindParam(":user", $userId);
            $requetePrepa->bindParam(":formation", $formationId);
            $requetePrepa->execute();

    } catch (Exception $e) {
        throw $e;
    }
}
    
}