<?php
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);

// sécurité
if (!isset($data['cart']) || !is_array($data['cart'])) {
    echo json_encode(["success" => false, "message" => "Panier vide"]);
    exit;
}

$cart = $data['cart'];

$total = 0;

foreach ($cart as $item) {
    $total += $item['total'];
}

// AVANT INSERT
$local_id = $data['local_id'] ?? null;

if($local_id){

    $check = $pdo->prepare("SELECT id FROM invoices WHERE local_id = ?");
    $check->execute([$local_id]);

    if($check->rowCount() > 0){
        echo json_encode(["success"=>true, "message"=>"Déjà enregistré"]);
        exit;
    }
}

/* INSERT FACTURE */
$stmt = $pdo->prepare("
INSERT INTO invoices (client, sucursale, facturateur, invoice_total, created, boutique, local_id)
VALUES ('client', 1, 1, ?, CURDATE(), 1, ?)
");

$stmt->execute([$total, $local_id]);

$invoice_id = $pdo->lastInsertId();

/* DETAILS + STOCK */
foreach ($cart as $item) {

    // récupérer produit
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE productCode = ?");
    $stmt->execute([$item['product_id']]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$p) continue;

    $qtyPCS = $item['qty'];

    if ($item['type'] == "PQ") {
        $qtyPCS = $item['qty'] * $p['nombreDePieceEnPaquet'];
    }

    // INSERT DETAIL
    $stmt = $pdo->prepare("
    INSERT INTO invoice_details 
    (product_id, product_name, unite, quantity, price, montant, benefices, dateInvoice, boutique, invoice_id)
    VALUES (?, ?, ?, ?, ?, ?, 0, CURDATE(), 1, ?)
    ");

    $stmt->execute([
        $item['product_id'],
        $item['name'],
        $item['type'],
        $item['qty'],
        $item['prix'],
        $item['total'],
        $invoice_id
    ]);

    // UPDATE STOCK
    $stmt = $pdo->prepare("
    UPDATE produit 
    SET quantityInStock = quantityInStock - ?
    WHERE productCode = ?
    ");
    $stmt->execute([$qtyPCS, $item['product_id']]);
}

echo json_encode(["success" => true]);