<?php
require_once("../config/database.php");

$stmt = $pdo->query("SELECT id, nomCategorie FROM categorieproduit");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $data
]);