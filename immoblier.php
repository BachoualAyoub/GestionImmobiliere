<?php
class Immobilier {
    protected $reference;
    protected $proprietaire;
    protected $localite;
    protected $surface;
    protected $nbPieces;
    protected $domaineUsage;

    public function __construct($reference, $proprietaire, $localite, $surface, $nbPieces, $domaineUsage) {
        $this->reference    = $reference;
        $this->proprietaire = $proprietaire;
        $this->localite     = $localite;
        $this->surface      = $surface;
        $this->nbPieces     = $nbPieces;
        $this->domaineUsage = $domaineUsage;
    }

    public function getReference()    { return $this->reference; }
    public function getProprietaire() { return $this->proprietaire; }
    public function getLocalite()     { return $this->localite; }
    public function getSurface()      { return $this->surface; }
    public function getNbPieces()     { return $this->nbPieces; }
    public function getDomaineUsage() { return $this->domaineUsage; }
}
?>