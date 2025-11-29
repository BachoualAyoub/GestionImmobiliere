<?php
require_once 'immoblier.php';
class Appartement extends Immobilier {
    private $SurfaceEspaceCommun;   

    public function __construct($reference, $proprietaire, $localite, $surface, $nbPieces, $domaineUsage, $SurfaceEspaceCommun) {
        parent::__construct($reference, $proprietaire, $localite, $surface, $nbPieces, $domaineUsage);
        $this->SurfaceEspaceCommun = $SurfaceEspaceCommun;
    }

    /**
     * Get the value of SurfaceEspaceCommun
     */ 
    public function getSurfaceEspaceCommun()
    {
        return $this->SurfaceEspaceCommun;
    }
}
?>