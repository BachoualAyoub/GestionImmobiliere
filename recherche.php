<?php
require_once 'config.php';
require_once 'CRUDAppartement.php';

$crud = new CRUDAppartement();
$resultat = null;
$message = "";
$ref = $_POST["ref"];

if ($ref > 0) {
    $resultat = $crud->RecupererApp($ref);
    if (!$resultat) {
        $message = "Aucun appartement trouvé pour cette reference.";
    }
} else {
        $message = "Veuillez saisir une reference valide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'un appartement</title>
</head>
<body>
    <h1>Recherche d'un appartement par référence</h1>

    <form method="post" action="">
        <label for="ref">Référence :</label>
        <input type="number" name="ref" id="ref" required>
        <button type="submit">Rechercher</button>
    </form>

    <br>

    <?php if (!empty($message)) : ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($resultat) : ?>
        <h2>Résultat</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Référence</th>
                <th>Propriétaire</th>
                <th>Localité</th>
                <th>Surface</th>
                <th>Nb pièces</th>
                <th>Domaine d'usage</th>
                <th>Surf. espace commun</th>
            </tr>
            <tr>
                <td><?php echo htmlspecialchars($resultat['Reference']); ?></td>
                <td><?php echo htmlspecialchars($resultat['Proprietaire']); ?></td>
                <td><?php echo htmlspecialchars($resultat['Localite']); ?></td>
                <td><?php echo htmlspecialchars($resultat['Surface']); ?></td>
                <td><?php echo htmlspecialchars($resultat['NbPieces']); ?></td>
                <td><?php echo htmlspecialchars($resultat['DomaineUsage']); ?></td>
                <td><?php echo htmlspecialchars($resultat['SurfaceEspaceCommun']); ?></td>
            </tr>
        </table>
    <?php endif; ?>

    <br>
    <a href="ListerAppartement.php">Retour à la liste des appartements</a>
</body>
</html>
