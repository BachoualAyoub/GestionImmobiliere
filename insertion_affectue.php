<?php
echo "Insertion affectuee avec succes.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>insertion_affectue</title>
</head>
<body>
    <form action="" method="get">
        <br><input type="submit" value="Lister" name="Lister">
    </form>
    
</body>
</html>

<?php
if (isset($_GET["Lister"])) {
    header('Location: ListerAppartement.php');
    exit();
}
?>