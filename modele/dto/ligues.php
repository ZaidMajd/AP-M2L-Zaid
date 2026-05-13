<?php 


class Ligues{
	private array $ligues ;

	public function __construct($array){
		if (is_array($array)) {
			$this->ligues = $array;
		}
	}

	public function getLigues(){
		return $this->ligues;
	}

	public function chercheLigue($unIdLigue){
		foreach ($this->ligues as $ligue) {
			if ($ligue->getIdLigue() == $unIdLigue) {
				return $ligue;
			}
		}
		return null;
	}
	
	
	
}