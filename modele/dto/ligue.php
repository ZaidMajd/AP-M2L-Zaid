<?php
require_once __DIR__ . '/../traits/Hydrate.php';
class Ligue{
    use Hydrate;
	private ?int $idLigue;
	private ?string $nomLigue;
    private ?string $site;
    private ?string $descriptif;
	private array $lesLigues = [];

	public function __construct(?int $unIdLigue  , ?string $unNomLigue , ?string  $site , ?string $descriptif){
		$this->idLigue = $unIdLigue;
        $this->nomLigue = $unNomLigue;
        $this->site = $site;
        $this->descriptif = $descriptif;
	}

    public function getIdLigue(): int{
		return $this->idLigue;
	}
	public function setIdLigue(int $unIdLigue): void{
	    $this->idLigue =  $unIdLigue;
	}

    public function getNomLigue(): string{
        return $this->nomLigue;
    }
    public function setNomLigue(string $unNomLigue): void{
	    $this->nomLigue =  $unNomLigue;
	}

    public function getSite(): string{
        return $this->site;
    }
    public function setSite(string $site): void{
	    $this->site =  $site;
	}

    public function getDescriptif(): string{
        return $this->descriptif;
    }
    public function setDescriptif(string $descriptif): void{
	    $this->descriptif =  $descriptif;
	}
}