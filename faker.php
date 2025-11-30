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

foreach ($appartements as $a) {

    $pro  = $a['proprietaire'];
    $loc  = $a['localite'];
    $surf = $a['surface'];
    $nbp  = $a['nbPieces'];
    $dom  = $a['domaineUsage'];
    $sec  = $a['surfaceEspaceCommun'];

    $sqlImm = "insert into Immobilier (Proprietaire, Localite, Surface, NbPieces, DomaineUsage)
               values ('$pro', '$loc', $surf, $nbp, '$dom')";
    $pdo->exec($sqlImm);

    $ref = $pdo->lastInsertId();

    $sqlApp = "insert into Appartement (Reference, SurfaceEspaceCommun)
               values ($ref, $sec)";
    $pdo->exec($sqlApp);
}

echo "Tables remplies avec des donnees fictives.";
