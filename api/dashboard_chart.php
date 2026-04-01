<?php
require_once("../config/database.php");

header("Content-Type: application/json");

try {

    $sql = "
    SELECT 
        DATE(created) as jour,
        SUM(invoice_total) as total
    FROM invoices
    WHERE created >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created)
    ORDER BY jour ASC
    ";

    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}