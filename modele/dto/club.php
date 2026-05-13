<?php
require_once __DIR__ . '/../traits/Hydrate.php';
class Club{
    use Hydrate;
	private ?int $idClub;
	private ?string $nomClub;
    private ?string $adresseClub;
    private ?string $idCommune;
    private ?int $idLigue;
	private array $lesClubs = [];

	public function __construct(?int $unIdClub  , ?string $unNomClub , ?string  $adresseClub , ?string $UnIdCommune, ?int $unIdLigue){
		$this->idClub = $unIdClub;
        $this->nomClub = $unNomClub;
        $this->adresseClub = $adresseClub;
        $this->idCommune = $UnIdCommune;
        $this->idLigue = $unIdLigue;
	}

    public function getIdClub(): int{
		return $this->idClub;
	}
	public function setIdClub(int $unIdClub): void{
	    $this->idClub =  $unIdClub;
	}

    public function getNomClub(): string{
        return $this->nomClub;
    }
    public function setNomClub(string $unNomClub): void{
	    $this->nomClub =  $unNomClub;
	}

    public function getAdresseClub(): string{
        return $this->adresseClub;
    }
    public function setAdresseClub(string $adresseClub): void{
	    $this->adresseClub =  $adresseClub;
	}

    public function getIdCommune(): string{
        return $this->idCommune;
    }
    public function setIdCommune(string $idCommune): void{
	    $this->idCommune =  $idCommune;
	}

    public function getIdLigue(): int{
		return $this->idLigue;
	}
	public function setIdLigue(int $unIdLigue): void{
	    $this->idLigue =  $unIdLigue;
	}
}