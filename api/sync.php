<?php
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);

$ventes = $data['ventes'];

foreach($ventes as $vente){

    // tu peux appeler ventes.php logique ici
    // ou copier logique insertion

}

echo json_encode(["success"=>true]);