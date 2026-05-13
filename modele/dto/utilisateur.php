<?php
class Utilisateur{
    #use Hydrate;
    private string $idUtilisateur;
    private string $nom;
    private string $prenom;
    private string $login;
    private string $mdp;
    private string $typeUtilisateur;
    /*Types d'utilisateur:
        Salarie
        Secretaire
        Benevole
        ResponsableRH
        ResponsableFormations*/
    private string $idLigue;
    private string $idClub;


    public function __construct(string $idUtilisateur, string $nom, string $prenom, string $login, string $mdp, string $typeUtilisateur, string $idLigue, string $idClub){
        $this->idUtilisateur = $idUtilisateur;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->login = $login;
        $this->mdp = $mdp;
        $this->typeUtilisateur = $typeUtilisateur;
        $this->idLigue = $idLigue;
        $this->idClub = $idClub;

    }


    public function getIdUtilisateur(): string{
        return $this->idUtilisateur;
    }

    public function setIdUtilisateur(string $newIdUtilisateur): void{
        $this->idUtilisateur = $newIdUtilisateur;
    }


    public function getNom(): string{
        return $this->nom;
    }

    public function setNom(string $newNom) : void{
        $this->nom = $newNom;
    }


    public function getPrenom() : string{
        return $this->prenom;
    }

    public function setPrenom(string $newPrenom) : void{
        $this->prenom = $newPrenom;
    }


    public function getLogin(): string{
        return $this->login;
    }

    public function setLogin($newLogin): void{
        $this->login = $newLogin;
    }


    public function getMDP(): string{
        return $this->mdp;
    }

    public function setMDP(string $newMDP) : void{
        $this->mdp = $newMDP;
    }


    public function getTypeUtilisateur(): string{
        return $this->typeUtilisateur;
    }

    public function setTypeUtilisateur(string $newTypeUtilisateur) : void{
        $this->typeUtilisateur = $newTypeUtilisateur;
    }


    public function getIdLigue(): string{
        return $this->idLigue;
    }

    public function setIdLigue(string $newIdLigue): void{
        $this->idLigue = $newIdLigue;
    }


    public function getIdClub(): string{
        return $this->idClub;
    }

    public function setIdClub($newIdClub) : void{
        $this->idClub = $newIdClub;
    }

}
?>
