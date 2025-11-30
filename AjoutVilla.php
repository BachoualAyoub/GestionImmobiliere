<?php
require_once 'config.php';
require_once 'villa.php';
require_once 'CRUDVilla.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Ajouter'])) {
    $pro = $_POST['pro'];
    $loc = $_POST['loc'];
    $sur = $_POST['sur'];
    $nbp = $_POST['nbp'];
    $dom = $_POST['dom'];
    $nbEtages = $_POST['nbEtages'];

    $villa = new Villa(null, $pro, $loc, (float)$sur, (int)$nbp, $dom, (int)$nbEtages);

    $crud = new CRUDVilla();
    $crud->AjouetVilla($villa);

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'une villa</title>
</head>
<body>
    <form method="post" action="">
        <fieldset>
        <legend>Ajout d'une villa</legend>
        <label for="pro">Propriétaire :</label>
        <input type="text" id="pro" name="pro" required><br><br>

        <label for="loc">Localité :</label>
        <input type="text" id="loc" name="loc" required><br><br>

        <label for="sur">Surface :</label>
        <input type="number" step="0.01" id="sur" name="sur" required><br><br>

        <label for="nbp">Nb pièces :</label>
        <input type="number" id="nbp" name="nbp" required><br><br>
        
        <label for="dom">DomaineUsage:</label>
        <select name="dom" id="dom" required>
            <option value="Bureau">Bureau</option>
            <option value="Domicile">Domicile</option>
        </select><br><br>

        <label for="nbEtages">Nombre d'étages :</label>
        <input type="number" id="nbEtages" name="nbEtages" required><br><br>

        <input type="submit" name="Ajouter" value="Ajouter">
        </fieldset>
    </form>

    <br>
    <a href="ListerVilla.php">Lister les villas</a>
</body>
</html>
