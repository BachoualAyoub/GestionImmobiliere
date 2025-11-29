<?php
class CRUDAppartement {
    private $connexion;
    function __construct()
    {
        $this->connexion = (new Config())->getPdo();

    }
    public function AjouetApp(Appartement $appartement) {
        $sql = "insert into immobilier (Proprietaire, Localite, Surface, NbPieces, DomaineUsage) 
                values (:pro, :loc, :sur, :nbp, :dom)";
        
        $stmtImm = $this->connexion->prepare($sql);
        $stmtImm->execute([
        ':pro' => $appartement->getProprietaire(),
        ':loc' => $appartement->getLocalite(),
        ':sur' => $appartement->getSurface(),
        ':nbp' => $appartement->getNbPieces(),
        ':dom' => $appartement->getDomaineUsage(),
        ]);

        $ref = $this->connexion->lastInsertId();

        $sqlApp = "insert into Appartement (Reference, SurfaceEspaceCommun) values (:ref, :sec)";
        $stmtApp = $this->connexion->prepare($sqlApp);
        $stmtApp->execute([
        ':ref' => $ref,
        ':sec' => $appartement->getSurfaceEspaceCommun()
    ]);



    }

    public function RecupererApp($ref) {
        $sql = "select i.*,a.SurfaceEspaceCommun from Immobilier i join Appartement a ON i.Reference = a.Reference where i.Reference = :ref";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([':ref' => $ref]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function SupprimerApp($ref) {
        $sql = "delete from immobilier where Reference = $ref";
        $res = $this->connexion->exec($sql);
    }

    public function ModifierApp($appartement) {

        $sqlImm = "update Immobilier
                   set Proprietaire = :pro,
                       Localite = :loc,
                       Surface = :sur,
                       NbPieces = :nbp,
                       DomaineUsage = :dom
                   where Reference = :ref";
        $stmtImm = $this->connexion->prepare($sqlImm);
        $stmtImm->execute([
            ':pro' => $appartement->getProprietaire(),
            ':loc' => $appartement->getLocalite(),
            ':sur' => $appartement->getSurface(),
            ':nbp' => $appartement->getNbPieces(),
            ':dom' => $appartement->getDomaineUsage(),
            ':ref' => $appartement->getReference()
        ]);

        $sqlApp = "update Appartement
                   set SurfaceEspaceCommun = :sec
                   where Reference = :ref";
        $stmtApp = $this->connexion->prepare($sqlApp);
        $stmtApp->execute([
            ':sec' => $appartement->getSurfaceEspaceCommun(),
            ':ref' => $appartement->getReference()
        ]);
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