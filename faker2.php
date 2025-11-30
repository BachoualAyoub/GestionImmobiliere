<?php
require_once 'config.php';
require_once 'villa.php';
require_once 'CRUDVilla.php';

$crud = new CRUDVilla();

$v1 = new Villa(null, "Proprio Villa 1", "Tunis", 200, 6, "Domicile", 2);
$v2 = new Villa(null, "Proprio Villa 2", "Ariana", 250, 7, "Domicile", 3);
$v3 = new Villa(null, "Proprio Villa 3", "Sousse", 300, 8, "Bureau", 4);

$crud->AjouetVilla($v1);
$crud->AjouetVilla($v2);
$crud->AjouetVilla($v3);

echo "Villas fictives insérées.";
?>
