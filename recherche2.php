<?php
require_once 'config.php';
require_once 'CRUDVilla.php';

$crud = new CRUDVilla();
$res = null;
$message = "";
$ref = $_POST["ref"] ?? '';

if ($ref > 0) {
    $res = $crud->RecupererVilla($ref);
    if (!$res) {
        $message = "Aucun Villa trouve pour cette reference.";
    }
} else {
        $message = "Veuillez saisir une reference valide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'un Villa</title>
</head>
<body>
    <h1>Recherche d'un Villa par référence</h1>

    <form method="post" action="">
        <label for="ref">Référence :</label>
        <input type="number" name="ref" id="ref" required>
        <button type="submit">Rechercher</button>
    </form>

    <br>

    <?php if (!empty($message)) : ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($res) : ?>
        <h2>Résultat</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Référence</th>
                <th>Propriétaire</th>
                <th>Localité</th>
                <th>Surface</th>
                <th>Nb pièces</th>
                <th>Domaine d'usage</th>
                <th>Nombre d'Etage</th>
            </tr>
            <tr>
                <td><?php echo htmlspecialchars($res['Reference']); ?></td>
                <td><?php echo htmlspecialchars($res['Proprietaire']); ?></td>
                <td><?php echo htmlspecialchars($res['Localite']); ?></td>
                <td><?php echo htmlspecialchars($res['Surface']); ?></td>
                <td><?php echo htmlspecialchars($res['NbPieces']); ?></td>
                <td><?php echo htmlspecialchars($res['DomaineUsage']); ?></td>
                <td><?php echo htmlspecialchars($res['NbPieces']); ?></td>
            </tr>
        </table>
    <?php endif; ?>

    <br>
    <a href="ListerVilla.php">Retour à la liste des Villas</a>
</body>
</html>
