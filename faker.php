<?php
require_once 'config.php';

$pdo = (new Config)->getPdo();

$appartements = [
    [
        'proprietaire' => 'Ali Ben Salem',
        'localite' => 'Tunis',
        'surface' => 120,
        'nbPieces' => 4,
        'domaineUsage' => 'Habitation',
        'surfaceEspaceCommun' => 30
    ],
    [
        'proprietaire' => 'Sara Trabelsi',
        'localite' => 'Ariana',
        'surface' => 90,
        'nbPieces' => 3,
        'domaineUsage' => 'Habitation',
        'surfaceEspaceCommun' => 20
    ],
    [
        'proprietaire' => 'Immo Plus',
        'localite' => 'Sousse',
        'surface' => 150,
        'nbPieces' => 5,
        'domaineUsage' => 'Bureau',
        'surfaceEspaceCommun' => 40
    ],
];

$sqlImm = "insert into Immobilier (Proprietaire, Localite, Surface, NbPieces, DomaineUsage)
           values (:prop, :loc, :surf, :nbp, :dom)";
$sqlApp = "insert into Appartement (Reference, SurfaceEspaceCommun)
           values (:ref, :sec)";

$stmtImm = $pdo->prepare($sqlImm);
$stmtApp = $pdo->prepare($sqlApp);

foreach ($appartements as $a) {

    $stmtImm->execute([
        ':prop' => $a['proprietaire'],
        ':loc'  => $a['localite'],
        ':surf' => $a['surface'],
        ':nbp'  => $a['nbPieces'],
        ':dom'  => $a['domaineUsage'],
    ]);


    $ref = $pdo->lastInsertId();

    $stmtApp->execute([
        ':ref' => $ref,
        ':sec' => $a['surfaceEspaceCommun'],
    ]);
}

echo "Tables remplies avec des donnees fictives.";
