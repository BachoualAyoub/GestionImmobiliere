<?php
require_once 'config.php';
require_once 'CRUDVilla.php';

$ref =$_GET['ref'];

$crud = new CRUDVilla();
$crud->SupprimerVilla($ref);

header('Location: ListerVilla.php');
exit;

