<?php

class CommuneDAO {
    public static function lesCommunes() {
        $requetePrepa = DBConnex::getInstance()->prepare(
            "SELECT idCommune, codePostal, nomCommune FROM commune ORDER BY nomCommune"
        );

        $requetePrepa->execute();

        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }
}
