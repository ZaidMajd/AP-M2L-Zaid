<?php

class Formation{
    private string $idFormation;
    private string $intitule;
    private string $descriptif;
    private string $dureeMinutes;
    private string $dateOuvertureInscription;
    private string $dateClotureInscriptionption;
    private int $effectifActuel;
    private int $effectifMax;

     // Constructor
     public function __construct(
        string $idFormation,
        string $intitule, 
        string $descriptif, 
        string $dureeMinutes, 
        string $dateOuvertureInscription, 
        string $dateClotureInscription, 
        int $effectifActuel,
        int $effectifMax
    ) {
        $this->idFormation = $idFormation;
        $this->intitule = $intitule;
        $this->descriptif = $descriptif;
        $this->dureeMinutes = $dureeMinutes;
        $this->dateOuvertureInscription = $dateOuvertureInscription;
        $this->dateClotureInscription = $dateClotureInscription;
        $this->effectifActuel = $effectifActuel;
        $this->effectifMax = $effectifMax;
    }

    // Getters
    public function getIdFormation(): string {
        return $this->idFormation;
    }


    public function getIntitule(): string {
        return $this->intitule;
    }

    public function getDescriptif(): string {
        return $this->descriptif;
    }

    public function getDureeMinutes(): string {
        return $this->dureeMinutes;
    }

    public function getDateOuvertureInscription(): string {
        return $this->dateOuvertureInscription;
    }

    public function getDateClotureInscription(): string {
        return $this->dateClotureInscription;
    }

    public function getEffectifActuel(): int {
        return $this->effectifActuel;
    }

    public function getEffectifMax(): int {
        return $this->effectifMax;
    }

    // Setters
    public function setIdFormation(string $idFormation): void {
        $this->idFormation = $idFormation;
    }

    public function setIntitule(string $intitule): void {
        $this->intitule = $intitule;
    }

    public function setDescriptif(string $descriptif): void {
        $this->descriptif = $descriptif;
    }

    public function setDureeMinutes(float $dureeMinutes): void {
        $this->dureeMinutes = $dureeMinutes;
    }

    public function setDateOuvertureInscription(string $dateOuvertureInscription): void {
        $this->dateOuvertureInscription = $dateOuvertureInscription;
    }

    public function setDateClotureInscription(string $dateClotureInscription): void {
        $this->dateClotureInscription = $dateClotureInscription;
    }

    public function setEffectifActuel(int $effectifActuel): void {
        $this->effectifActuel = $effectifActuel;
    }

    public function setEffectifMax(int $effectifMax): void {
        $this->effectifMax = $effectifMax;
    }
}
