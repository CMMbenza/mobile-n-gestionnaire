<?php
header("Content-Type: application/json");

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("../config/database.php");

// récupérer JSON
$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if(empty($username) || empty($password)){
    echo json_encode([
        "success"=>false,
        "message"=>"Tous les champs sont obligatoires"
    ]);
    exit;
}

// requête
$stmt = $pdo->prepare("SELECT admin_id, username, password FROM user WHERE username = ?");
$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])){
    
    echo json_encode([
        "success"=>true,
        "user"=>[
            "id"=>$user['admin_id'],
            "username"=>$user['username']
        ]
    ]);

} else {
    echo json_encode([
        "success"=>false,
        "message"=>"Identifiants incorrects"
    ]);
}