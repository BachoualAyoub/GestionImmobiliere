<?php
require_once 'config.php';
require_once 'villa.php';

class CRUDVilla {
    private $connexion;

    function __construct()
    {
        $this->connexion = (new Config())->getPdo();
    }

    public function AjouetVilla(Villa $villa) {
        $pro = $villa->getProprietaire();
        $loc = $villa->getLocalite();
        $sur = $villa->getSurface();
        $nbp = $villa->getNbPieces();
        $dom = $villa->getDomaineUsage();

        $sqlImm = "insert into Immobilier (Proprietaire, Localite, Surface, NbPieces, DomaineUsage)
                   values ('$pro', '$loc', $sur, $nbp, '$dom')";
        $this->connexion->exec($sqlImm);

        $ref = $this->connexion->lastInsertId();

        $nbEtages = $villa->getNbEtages();

        $sqlVilla = "insert into Villa (Reference, NbEtages)
                     values ($ref, $nbEtages)";
        $this->connexion->exec($sqlVilla);
    }

    public function RecupererVilla($ref) {
        $sql = "select i.*, v.NbEtages
                from Immobilier i
                join Villa v ON i.Reference = v.Reference
                where i.Reference = $ref";
        $res = $this->connexion->query($sql);
        return $res->fetch(PDO::FETCH_ASSOC);
    }

    public function SupprimerVilla($ref) {
        $sql = "delete from Immobilier where Reference = $ref";
        $this->connexion->exec($sql);
    }

    public function ModifierVilla(Villa $villa) {
        $ref = $villa->getReference();
        $pro = $villa->getProprietaire();
        $loc = $villa->getLocalite();
        $sur = $villa->getSurface();
        $nbp = $villa->getNbPieces();
        $dom = $villa->getDomaineUsage();
        $nbEtages = $villa->getNbEtages();

        $sqlImm = "update Immobilier
                   set Proprietaire = '$pro',
                       Localite = '$loc',
                       Surface = $sur,
                       NbPieces = $nbp,
                       DomaineUsage = '$dom'
                   where Reference = $ref";
        $this->connexion->exec($sqlImm);

        $sqlVilla = "update Villa
                     set NbEtages = $nbEtages
                     where Reference = $ref";
        $this->connexion->exec($sqlVilla);
    }

    public function ListerVilla() {
        $sql = "select i.*, v.NbEtages
                from Immobilier i
                join Villa v ON i.Reference = v.Reference";
        $res = $this->connexion->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>