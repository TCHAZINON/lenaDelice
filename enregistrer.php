<?php
session_start();
include 'conexion.php';

// Récupération des données du formulaire
$plat_id = $_POST['plat_id'];
$prix_unitaire = $_POST['prix_unitaire'];
$quantite = $_POST['quantite'];
$nom_client = $_POST['nom_client'];
$telephone = $_POST['telephone'];
$adresse = $_POST['adresse'];
$livraison_mode = $_POST['livraison_mode'];
$date_livraison = $_POST['date_livraison'] ?? null;
$total = $prix_unitaire * $quantite;

try {
    $pdo->beginTransaction();

    // 1. Enregistrer la commande
    $stmt = $pdo->prepare("
        INSERT INTO commandes (nom_client, telephone, adresse, livraison_mode, date_livraison, date_commande)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$nom_client, $telephone, $adresse, $livraison_mode, $date_livraison]);
    $commande_id = $pdo->lastInsertId();

    // 2. Enregistrer le plat dans commande_plats
    $stmt = $pdo->prepare("
        INSERT INTO commande_plats (commande_id, plat_id, quantite, prix_unitaire, total)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$commande_id, $plat_id, $quantite, $prix_unitaire, $total]);

    $pdo->commit();

    $_SESSION['derniere_commande_id'] = $commande_id;
    header("Location: confirmation.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo "❌ Erreur : " . $e->getMessage();
}