<?php
$host = "localhost";
$dbname = "ngestionnaire_gestionnaire"; // ⚠️ ton nom de base
$username = "ngestionnaire_notechos";
$password = "%nQp$,-w+HWh";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["success"=>false,"message"=>"Erreur DB"]);
    exit;
}