<?php
session_start();
include 'conexion.php';

// Si le panier est vide
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    echo "<h2>Votre panier est vide.</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
</head>
<body>
    <h1>Votre panier</h1>

    <table border="1">
        <tr>
            <th>Plat</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Sous-total</th>
        </tr>

        <?php
        $total = 0;

        foreach ($_SESSION['panier'] as $id => $quantite) {
            $stmt = $pdo->prepare("SELECT * FROM plats WHERE id = ?");
            $stmt->execute([$id]);
            $plat = $stmt->fetch();

            if ($plat) {
                $sous_total = $plat['prix'] * $quantite;
                $total += $sous_total;

                echo "<tr>
                        <td>{$plat['nom']}</td>
                        <td>{$plat['prix']} FCFA</td>
                        <td>{$quantite}</td>
                        <td>" . number_format($sous_total, 2) . " FCFA</td>
                      </tr>";
            }
        }
        ?>

        <tr>
            <td colspan="3"><strong>Total</strong></td>
            <td><strong><?= number_format($total, 2) ?> FCFA</strong></td>
        </tr>
    </table>

    <form action="enregistrer.php" method="post">
        <button type="submit">Confirmer la commande</button>
    </form>
</body>
</html>
