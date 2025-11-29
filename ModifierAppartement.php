<?php
require_once 'config.php';
require_once 'appartement.php';
require_once 'CRUDAppartement.php';

$ref = $_POST['ref'] ?? '';
$pro = $_POST['pro'] ?? '';
$loc = $_POST['loc'] ?? '';
$sur = $_POST['sur'] ?? '';
$nbp = $_POST['nbp'] ?? '';
$dom = $_POST['dom'] ?? '';
$sec = $_POST['sec'] ?? '';


if (isset($_POST['Modifier'])) {
    $appartement = new Appartement($ref, $pro, $loc, $sur, $nbp, $dom, $sec);
    $crudApp = new CRUDAppartement();
    $crudApp->ModifierApp($appartement);
    header("Location: ListerAppartement.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModifierAppartement</title>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <legend>Modification des donnees d'un Appartement</legend>
        
        <label for="ref">Reference:</label>
        <input type="text" name="ref" id="ref" required><br><br>

        <label for="pro">Proprietaire:</label>
        <input type="text" id="pro" name="pro" required><br><br>

        <label for="loc">Localite:</label>
        <input type="text" id="loc" name="loc" required><br><br>

        <label for="sur">Surface:</label>
        <input type="text" id="sur" name="sur" required><br><br>

        <label for="nbp">NbPieces:</label>
        <input type="text" id="nbp" name="nbp" required><br><br>

        <label for="dom">DomaineUsage:</label>
        <select name="dom" id="dom" required>
            <option value="Bureau">Bureau</option>
            <option value="Domicile">Domicile</option>
        </select><br><br>

        <label for="sec">SurfaceEspaceCommun:</label>
        <input type="text" id="sec" name="sec" required><br><br>

        <input type="submit" value="Modifier" name="Modifier">

        </fieldset>
    </form>
</body>
</html>