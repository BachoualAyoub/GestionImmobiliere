<?php
class CRUDAppartement {
    private $connexion;

    function __construct()
    {
        $this->connexion = (new Config())->getPdo();
    }

    public function AjouetApp(Appartement $appartement) {
        $pro = $appartement->getProprietaire();
        $loc = $appartement->getLocalite();
        $sur = $appartement->getSurface();
        $nbp = $appartement->getNbPieces();
        $dom = $appartement->getDomaineUsage();

        $sqlImm = "insert into Immobilier (Proprietaire, Localite, Surface, NbPieces, DomaineUsage)
                   values ('$pro', '$loc', $sur, $nbp, '$dom')";
        $this->connexion->exec($sqlImm);

        $ref = $this->connexion->lastInsertId();

        $sec = $appartement->getSurfaceEspaceCommun();

        $sqlApp = "insert into Appartement (Reference, SurfaceEspaceCommun)
                   values ($ref, $sec)";
        $this->connexion->exec($sqlApp);
    }

    public function RecupererApp($ref) {
        $sql = "select i.*, a.SurfaceEspaceCommun
                from Immobilier i
                join Appartement a ON i.Reference = a.Reference
                where i.Reference = $ref";
        $res = $this->connexion->query($sql);
        return $res->fetch(PDO::FETCH_ASSOC);
    }

    public function SupprimerApp($ref) {
        $sql = "delete from Immobilier where Reference = $ref";
        $this->connexion->exec($sql);
    }

    public function ModifierApp(Appartement $appartement) {
        $ref = $appartement->getReference();
        $pro = $appartement->getProprietaire();
        $loc = $appartement->getLocalite();
        $sur = $appartement->getSurface();
        $nbp = $appartement->getNbPieces();
        $dom = $appartement->getDomaineUsage();
        $sec = $appartement->getSurfaceEspaceCommun();

        $sqlImm = "update Immobilier
                   set Proprietaire = '$pro',
                       Localite = '$loc',
                       Surface = $sur,
                       NbPieces = $nbp,
                       DomaineUsage = '$dom'
                   where Reference = $ref";
        $this->connexion->exec($sqlImm);

        $sqlApp = "update Appartement
                   set SurfaceEspaceCommun = $sec
                   where Reference = $ref";
        $this->connexion->exec($sqlApp);
    }

    public function ListerApp() {
        $sql = "select i.*, a.SurfaceEspaceCommun
                from Immobilier i
                join Appartement a ON i.Reference = a.Reference";
        $res = $this->connexion->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
