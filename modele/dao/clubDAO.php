<?php
require_once './modele/dto/club.php';
class ClubDAO{
   
    // retourne les clubs d'une ligue spécifique
    public static function lesClubsParLigue($idLigue) {
        $result = [];
        $requetePrepa = DBConnex::getInstance()->prepare(
            "SELECT * FROM club WHERE idLigue = :idLigue"
        );
        $requetePrepa->bindParam(':idLigue', $idLigue, PDO::PARAM_INT);
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 

        if (!empty($liste)) {
            foreach ($liste as $club) {
                $unClub = new Club(null, null, null, null, null);
                $unClub->hydrate($club);
                $result[] = $unClub;
            }
        }
        return $result;
    }
       
    public static function ajouterClub($nom, $adresse, $idCommune, $idLigue) {

        $pdo = DBConnex::getInstance();
        $idCommune = filter_var($idCommune, FILTER_VALIDATE_INT) ? $idCommune : null;

        $sql = "INSERT INTO club(nomClub, adresseClub, idCommune, idLigue)
                VALUES(:nom, :adresse, :commune, :ligue)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':adresse' => $adresse,
            ':commune' => $idCommune,
            ':ligue' => $idLigue
        ]);
    }

    public static function modifierClub($id, $nom, $adresse, $idCommune, $idLigue) {

        $pdo = DBConnex::getInstance();
        $idCommune = filter_var($idCommune, FILTER_VALIDATE_INT) ? $idCommune : null;

        $sql = "UPDATE club
                SET nomClub = :nom,
                    adresseClub = :adresse,
                    idCommune = :commune,
                    idLigue = :ligue
                WHERE idClub = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id,
            ':nom' => $nom,
            ':adresse' => $adresse,
            ':commune' => $idCommune,
            ':ligue' => $idLigue
        ]);
    }

    public static function supprimerClub($id) {

        $pdo = DBConnex::getInstance();

        $sql = "DELETE FROM club WHERE idClub = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);
    }
}
