<?php
   class DemandeInscription {
    private Utilisateur $utilisateur;
    private Formation $formation;
    private string $etatDemande;
    /*
    Les états:
        0 -> En Attente
        1 -> Refuse
        2 -> Valide*/



    // Constructor
    public function __construct(
        Utilisateur $utilisateur,
        Formation $formation,
        string $etatDemande  
    ) {
        $this->utilisateur = $utilisateur;
        $this->formation = $formation;
        $this->etatDemande = $etatDemande;
    }

    // Getters

    public function getUtilisateur(): Utilisateur {
        return $this->utilisateur;
    }

    public function getFormation(): Formation {
        return $this->formation;
    }

    public function getEtatDemande(): string {
        return $this->etatDemande;
    }

    // Setters

    public function setUtilisateur(Utilisateur $utilisateur): void {
        $this->utilisateur = $utilisateur;
    }

    public function setFormation(Formation $formation): void {
        $this->formation = $formation;
    }

    public function setEtatDemande(string $etatDemande): void {
        $this->etatDemande = $etatDemande;
    }
}