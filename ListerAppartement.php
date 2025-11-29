<?php
require_once 'config.php';
require_once 'CRUDAppartement.php';

$crudApp = new CRUDAppartement();
$liste = $crudApp->ListerApp();
//echo "<pre>";
//echo " "; print_r($liste);
//echo "</pre>";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ListerAppartement</title>
</head>
<body>
    <form action="" method="POST">
        <fieldset>
            <legend>Modification des donnes d'un appartement</legend>
            <table border="1">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Proprietaire</th>
                        <th>Localite</th>
                        <th>Surface</th>
                        <th>Usage</th>
                        <th>NbPieces</th>
                        <th>Espace commun</th>
                        <th colspan="2">Action</th>

                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php foreach ($liste as $appartement): ?>
                            <tr>
                                <td><?php echo $appartement['Reference']; ?></td>
                                <td><?php echo $appartement['Proprietaire']; ?></td>
                                <td><?php echo $appartement['Localite']; ?></td>
                                <td><?php echo $appartement['Surface']; ?></td>
                                <td><?php echo $appartement['DomaineUsage']; ?></td>
                                <td><?php echo $appartement['NbPieces']; ?></td>
                                <td><?php echo $appartement['SurfaceEspaceCommun']; ?></td>
                                <td><a href="ModifierAppartement.php?ref=<?php echo $appartement['Reference']; ?>">Modifier</a></td>
                                <td><a href="SupprimerAppartement.php?ref=<?php echo $appartement['Reference']; ?>">Supprimer</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </fieldset>
        <a href="recherche.php">Recherche par reference</a>
    </form>
</body>
</html>