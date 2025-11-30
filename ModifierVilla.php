<?php
require_once 'config.php';
require_once 'villa.php';
require_once 'CRUDVilla.php';

$ref = $_POST['ref'] ?? '';
$pro = $_POST['pro'] ?? '';
$loc = $_POST['loc'] ?? '';
$sur = $_POST['sur'] ?? '';
$nbp = $_POST['nbp'] ?? '';
$dom = $_POST['dom'] ?? '';
$nbEtages = $_POST['nbEtages'] ?? '';

if (isset($_POST['Modifier'])) {
    $villa = new Villa($ref, $pro, $loc, $sur, $nbp, $dom, $nbEtages);
    $crudVilla = new CRUDVilla();
    $crudVilla->ModifierVilla($villa);
    header("Location: ListerVilla.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModifierVilla</title>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <legend>Modification des donnees d'une Villa</legend>
        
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

            <label for="nbEtages">NbEtages:</label>
            <input type="text" id="nbEtages" name="nbEtages" required><br><br>

            <input type="submit" value="Modifier" name="Modifier">

        </fieldset>
    </form>
</body>
</html>
