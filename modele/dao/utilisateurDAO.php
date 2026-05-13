<?php
class UtilisateurDAO {
    public static function verification(Utilisateur $utilisateur) {
        $login = $utilisateur->getLogin();
        $mdp = $utilisateur->getMDP();

        // Requête pour récupérer l'utilisateur correspondant au login
        $requetePrepa = DBConnex::getInstance()->prepare("
            SELECT login, typeUtilisateur, idUtilisateur, nom , prenom
            FROM utilisateur
            WHERE login = :login
            AND mdp = md5(:mdp)
        ");

        // Liaison des paramètres
        $requetePrepa->bindParam(":login", $login);
        $requetePrepa->bindParam(":mdp", $mdp);

        
        $requetePrepa->execute();

        // Renvoyer les informations de l'utilisateur trouvé, s'il existe
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }


     public static function hasPendingOrAcceptedDemand($idUtilisateur, $idFormation) {
        $requetePrepa = DBConnex::getInstance()->prepare("
            SELECT COUNT(*) FROM inscrit_a 
            WHERE idUtilisateur = :idUtilisateur 
            AND idFormation = :idFormation 
            AND etat IN (0, 2)  
        ");
        $requetePrepa->bindParam(':idUtilisateur', $idUtilisateur);
        $requetePrepa->bindParam(':idFormation', $idFormation);
        $requetePrepa->execute();
    
        return $requetePrepa->fetchColumn() > 0; 
    }

    public static function hasRejectedDemand($idUtilisateur, $idFormation) {
        $requetePrepa = DBConnex::getInstance()->prepare("
            SELECT COUNT(*) FROM inscrit_a 
            WHERE idUtilisateur = :idUtilisateur 
            AND idFormation = :idFormation 
            AND etat = 1  
        ");
        $requetePrepa->bindParam(':idUtilisateur', $idUtilisateur);
        $requetePrepa->bindParam(':idFormation', $idFormation);
        $requetePrepa->execute();
    
        return $requetePrepa->fetchColumn() > 0; 
    }

    public static function getUserDetailsById($id){
        $sql = "SELECT nom, prenom, typeUtilisateur FROM utilisateur WHERE idUtilisateur = :idUtilisateur";

        try{
            $prepared = DBConnex::getInstance()->prepare($sql);

            $prepared->bindParam(":idUtilisateur", $id);

            $prepared->execute();

            return $prepared->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e){
            die($e->getMessage());
        }
    }

    
}

?>