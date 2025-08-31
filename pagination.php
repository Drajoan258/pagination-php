<?php

$results_per_page = 4; //Permet de donner un nombre de page


//Ce code permet de déterminer le nombre de produits dans ma BDD
$sql = "SELECT COUNT(id) AS total FROM produits";
$stmt = $conn->prepare($sql);
$stmt->execute();
$total_results = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Plafond à atteindre qui est de diviser les variables "total_results" avec "results_per_page"
$total_pages = ceil($total_results/$results_per_page);

  // Je dis que si la page existe, je définie la page comme égale à 1
$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
$age = max(1, min($page, $total_pages));

$start_from = ($page - 1) * $results_per_page;

$sql = "SELECT * FROM produits LIMIT :start_from, :results_per_page";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":start_from", $start_from, PDO::PARAM_INT);
$stmt->bindValue("results_per_page", $results_per_page, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);