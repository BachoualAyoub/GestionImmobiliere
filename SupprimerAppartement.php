<?php
require_once 'config.php';
require_once 'CRUDAppartement.php';


$ref = (int) $_GET['ref'];

$crud = new CRUDAppartement();
$crud->SupprimerApp($ref);

header('Location: ListerAppartement.php');
exit;
