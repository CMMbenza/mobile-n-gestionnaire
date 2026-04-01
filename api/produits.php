<?php
require_once("../config/database.php");

header("Content-Type: application/json");

try {

    $sql = "
    SELECT 
        p.productCode,
        p.code_barre,
        p.productName,
        p.prixDeVentePCS,
        p.prixDeVentePQ,
        p.quantityInStock,
        p.nbre_pc,
        c.nomCategorie,
        s.nom as nomSucursale
    FROM produit p
    LEFT JOIN categorieproduit c ON p.categorie = c.id
    LEFT JOIN surcusale s ON p.sucursale = s.id
    WHERE 1=1
    ";

    $params = [];

    // 🔥 FILTRE SEARCH (AJOUT IMPORTANT)
    if (!empty($_GET['search'])) {
        $sql .= " AND p.productName LIKE ?";
        $params[] = "%" . $_GET['search'] . "%";
    }

    // TES FILTRES EXISTANTS (on garde)
    if (!empty($_GET['categorie'])) {
        $sql .= " AND p.categorie = ?";
        $params[] = $_GET['categorie'];
    }

    if (!empty($_GET['sucursale'])) {
        $sql .= " AND p.sucursale = ?";
        $params[] = $_GET['sucursale'];
    }

    // 🔥 LIMIT pour autocomplete (optionnel mais conseillé)
    if (!empty($_GET['search'])) {
        $sql .= " LIMIT 10";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $produits
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}