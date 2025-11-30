<?php
require_once 'immoblier.php';

class Villa extends Immobilier {
    private $nbEtages;

    public function __construct($reference, $proprietaire, $localite, $surface, $nbPieces, $domaineUsage, $nbEtages) {
        parent::__construct($reference, $proprietaire, $localite, $surface, $nbPieces, $domaineUsage);
        $this->nbEtages = $nbEtages;
    }

    public function getNbEtages() {
        return $this->nbEtages;
    }
}
?>
