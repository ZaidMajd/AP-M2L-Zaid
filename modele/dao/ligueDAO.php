<?php
require_once './modele/dto/ligue.php';
class LigueDAO{
    
       
    public static function lesLigues(){
        $result = [];
        $requetePrepa = DBConnex::getInstance()->prepare("select * from ligue" );
       
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 
        
        if(!empty($liste)){
            foreach($liste as $ligue){
                $uneLigue = new Ligue(null,null,null,null);
                $uneLigue->hydrate($ligue);
                $result[] = $uneLigue;
            }
        }
        return $result;
    }
    
    
    public static function ajouterLigue($nom, $site, $descriptif) {
        $pdo = DBConnex::getInstance();
        $sql = "INSERT INTO ligue (nomLigue, site, descriptif) VALUES (:nom, :site, :desc)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':site' => $site,
            ':desc' => $descriptif
        ]);
    }
    
    public static function modifierLigue($id, $nom, $site, $descriptif) {
        $pdo = DBConnex::getInstance();
        $sql = "UPDATE ligue SET nomLigue = :nom, site = :site, descriptif = :desc WHERE idLigue = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':site' => $site,
            ':desc' => $descriptif,
            ':id' => $id
        ]);
    }
    
    public static function supprimerLigue($id) {
        $pdo = DBConnex::getInstance();
        $sql = "DELETE FROM ligue WHERE idLigue = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
}
