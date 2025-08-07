<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['derniere_commande_id'])) {
    echo "<p>❌ Aucune commande trouvée.</p>";
    exit;
}

$commande_id = $_SESSION['derniere_commande_id'];

// 🔹 Infos commande
$stmt_commande = $pdo->prepare("
    SELECT nom_client, telephone, adresse, livraison_mode, date_livraison, date_commande, statut
    FROM commandes
    WHERE id = ?
");
$stmt_commande->execute([$commande_id]);
$commande = $stmt_commande->fetch();

// 🔹 Plats commandés
$stmt_plats = $pdo->prepare("
    SELECT p.nom, cp.quantite, p.prix
    FROM commande_plats cp
    JOIN plats p ON cp.plat_id = p.id
    WHERE cp.commande_id = ?
");
$stmt_plats->execute([$commande_id]);
$plats = $stmt_plats->fetchAll();

$total_general = 0;
?>
<html lang="en">
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lenadelice</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <meta name="theme-color" content="#1f2937" />
</head>

<body class="flex flex-col min-h-screen bg-gray-900 text-white">
    <!-- Image de fond -->
<div class="fixed inset-0 z-0">
  <img src="index/arriere.jpg" alt="Fond culinaire"
       class="w-full h-full object-cover opacity-30 md:opacity-40 blur-sm scale-105" />
</div>
<div class="relative z-10">

<!-- Navigation -->
<nav class="bg-gray-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center">
        <img class="h-8 w-auto mr-2" src="lena.jpg" alt="Lenadelice">
        <span class="text-white font-bold text-xl">LenaDelice</span>
      </div>
      <div class="hidden md:flex space-x-4">
        <a href="index.html" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">Accueil</a>
        <a href="menu.php" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">Menu</a>
        <a href="propos.php" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">À propos</a>
        <a href="https://wa.me/228XXXXXXXX" target="_blank" class="text-green-400 hover:text-green-300 px-3 py-2 text-sm">WhatsApp</a>
      </div>
      <div class="md:hidden">
        <button id="menu-toggle" class="text-gray-300 hover:text-white focus:outline-none">☰</button>
      </div>
    </div>
  </div>
  <div id="mobile-menu" class="hidden md:hidden px-4 pb-4">
    <a href="index.html" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">Accueil</a>
    <a href="menu.php" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">Menu</a>
    <a href="propos.php" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">À propos</a>
    <a href="https://wa.me/228XXXXXXXX" target="_blank" class="block text-green-400 hover:text-green-300 px-3 py-2 text-sm">WhatsApp</a>
  </div>
</nav>

<main class="max-w-md mx-auto p-4 bg-gray-800 text-white rounded-lg shadow-lg mt-6 space-y-4">
  <h2 class="text-xl font-bold text-green-400">✅ Confirmation de votre commande</h2>

  <!-- Infos client -->
  <section>
    <h3 class="text-xl font-semibold mb-2">👤 Informations client</h3>
    <ul class="space-y-1 text-gray-200">
      <li><strong>Nom :</strong> <?= htmlspecialchars($commande['nom_client']) ?></li>
      <li><strong>Téléphone :</strong> <?= htmlspecialchars($commande['telephone']) ?></li>
      <li><strong>Adresse :</strong> <?= htmlspecialchars($commande['adresse']) ?></li>
      <li><strong>Mode de livraison :</strong> <?= htmlspecialchars($commande['livraison_mode']) ?></li>
      <li><strong>Date souhaitée :</strong> <?= $commande['date_livraison'] ?? 'Non précisée' ?></li>
      <li><strong>Date de commande :</strong> <?= $commande['date_commande'] ?></li>
      <li><strong>Statut :</strong> <?= htmlspecialchars($commande['statut']) ?></li>
    </ul>
  </section>

  <!-- Plats commandés -->
  <section>
    <h3 class="text-xl font-semibold mb-2">🍽️ Plats commandés</h3>
    <div class="overflow-x-auto">
      <table class="w-full text-left border border-gray-700 rounded-lg">
        <thead class="bg-gray-700 text-green-300">
          <tr>
            <th class="px-4 py-2">Plat</th>
            <th class="px-4 py-2">Quantité</th>
            <th class="px-4 py-2">Prix unitaire</th>
            <th class="px-4 py-2">Total</th>
          </tr>
        </thead>
        <tbody class="bg-gray-900 text-white">
          <?php foreach ($plats as $plat): 
            $nom = htmlspecialchars($plat['nom']);
            $quantite = (int)$plat['quantite'];
            $prix_unitaire = (int)$plat['prix'];
            $total = $quantite * $prix_unitaire;
            $total_general += $total;
          ?>
          <tr class="border-t border-gray-700">
            <td class="px-4 py-2"><?= $nom ?></td>
            <td class="px-4 py-2"><?= $quantite ?></td>
            <td class="px-4 py-2"><?= $prix_unitaire ?> FCFA</td>
            <td class="px-4 py-2"><?= $total ?> FCFA</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="mt-4 text-lg font-bold text-yellow-400">💰 Total à payer : <?= $total_general ?> FCFA</p>
  </section>

  <!-- Liens -->
  <div class="flex flex-col sm:flex-row gap-4 mt-6">
    <a href="index.html" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-center">🏠 Retour à l'accueil</a>
    <a href="menu.php" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded text-center">➕ Passer une nouvelle commande</a>
  </div>

</main>
<footer class="bg-gray-900 text-gray-300 text-center py-6 mt-12">  <p class="text-sm sm:text-base tracking-wide">
    &copy; 2025 <span class="font-semibold text-white">Lenadelice</span>. Tous droits réservés.
  </p>
</footer>
</div>
<main class="max-w-md mx-auto p-4 bg-gray-800 text-white rounded-lg shadow-lg mt-6 space-y-4">