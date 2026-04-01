<?php
require_once("../config/database.php");

header("Content-Type: application/json");

try {

    // TOTAL PRODUITS
    $stmt1 = $pdo->query("SELECT COUNT(*) as total FROM produit");
    $produits = $stmt1->fetch(PDO::FETCH_ASSOC)['total'];

    // VENTES DU JOUR
    $stmt2 = $pdo->query("
        SELECT COUNT(*) as total 
        FROM invoices 
        WHERE DATE(created) = CURDATE()
    ");
    $ventes = $stmt2->fetch(PDO::FETCH_ASSOC)['total'];

    // MONTANT DU JOUR
    $stmt3 = $pdo->query("
        SELECT SUM(invoice_total) as total 
        FROM invoices 
        WHERE DATE(created) = CURDATE()
    ");
    $montant = $stmt3->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        "success" => true,
        "data" => [
            "produits" => $produits,
            "ventes" => $ventes,
            "montant" => $montant ? $montant : 0
        ]
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}