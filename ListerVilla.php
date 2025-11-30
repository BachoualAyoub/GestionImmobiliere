<?php
require_once 'config.php';
require_once 'CRUDVilla.php';

$crud = new CRUDVilla();
$villas = $crud->ListerVilla();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des villas</title>
</head>
<body>
    <h1>Liste des villas</h1>

    <a href="AjoutVilla.php">Ajouter une villa</a>
    <br><br>

    <table border="1">
        <tr>
            <th>Référence</th>
            <th>Propriétaire</th>
            <th>Localité</th>
            <th>Surface</th>
            <th>Nb pièces</th>
            <th>Domaine</th>
            <th>Nb étages</th>
            <th colspan="2">Actions</th>
        </tr>
            <?php foreach ($villas as $v) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($v['Reference']); ?></td>
                    <td><?php echo htmlspecialchars($v['Proprietaire']); ?></td>
                    <td><?php echo htmlspecialchars($v['Localite']); ?></td>
                    <td><?php echo htmlspecialchars($v['Surface']); ?></td>
                    <td><?php echo htmlspecialchars($v['NbPieces']); ?></td>
                    <td><?php echo htmlspecialchars($v['DomaineUsage']); ?></td>
                    <td><?php echo htmlspecialchars($v['NbEtages']); ?></td>

                    <td><a href="ModifierVilla.php?ref=<?php echo $v['Reference']; ?>">Modifier</a></td>
                    <td><a href="SupprimerVilla.php?ref=<?php echo $v['Reference']; ?>">Supprimer</a></td>
                </tr>
            <?php endforeach; ?>
    </table>
</body>
</html>
