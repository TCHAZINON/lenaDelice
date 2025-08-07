<?php
include 'conexion.php';

$plat = null;
if (isset($_GET['plat'])) {
  $id = (int)$_GET['plat'];
  $stmt = $pdo->prepare("SELECT * FROM plats WHERE id = ?");
  $stmt->execute([$id]);
  $plat = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lenadelice</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <meta name="theme-color" content="#1f2937" />
</head>

<body class="relative flex flex-col min-h-screen bg-gray-100 text-gray-800">

  <!-- Image de fond -->
  <div class="fixed inset-0 z-0">
  <img src="index/arriere.jpg" alt="Fond culinaire"
       class="w-full h-full object-cover opacity-30 md:opacity-40 blur-sm scale-105" />
</div>

  <!-- CONTENU PRINCIPAL AU-DESSUS DU FOND -->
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
    <a href="propos.php" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm">À propos</a>
    <a href="https://wa.me/228XXXXXXXX" target="_blank" class="block text-green-400 hover:text-green-300 px-3 py-2 text-sm">WhatsApp</a>
  </div>
</nav>
    <!-- Plat sélectionné -->
    <?php if ($plat): ?>
<div class="bg-gray-900 bg-opacity-70 rounded-lg p-6 shadow-lg">
          <h2 class="text-xl font-bold text-green-400 mb-2">🍽️ Plat sélectionné</h2>
        <p class="text-lg"><strong>Nom :</strong> <?= htmlspecialchars($plat['nom']) ?></p>
        <p class="text-lg"><strong>Prix unitaire :</strong> <span id="prix-unitaire" class="text-yellow-300"><?= $plat['prix'] ?></span> FCFA</p>
      </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" action="enregistrer.php" class="bg-gray-800 p-4 rounded-lg shadow-md text-white space-y-4 max-w-3xl mx-auto">

  <input type="hidden" name="plat_id" value="<?= $plat ? $plat['id'] : '' ?>">
  <input type="hidden" name="prix_unitaire" value="<?= $plat['prix'] ?>">

  <!-- Ligne 1 : Quantité + Total -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium mb-1">🍽️ Quantité</label>
      <input type="number" id="quantite" name="quantite" min="1" value="1"
        class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">💰 Total à payer</label>
      <input type="text" id="total" readonly
        class="w-full p-2 rounded bg-gray-700 text-green-400 font-semibold border border-gray-600">
    </div>
  </div>

  <!-- Ligne 2 : Nom + Téléphone -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium mb-1">👤 Nom</label>
      <input type="text" name="nom_client" required
        class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">📞 Téléphone</label>
      <input type="text" name="telephone" required
        class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500">
    </div>
  </div>

  <!-- Ligne 3 : Adresse -->
  <div>
    <label class="block text-sm font-medium mb-1">📍 Adresse</label>
    <textarea name="adresse" rows="2"
      class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500"></textarea>
  </div>

  <!-- Ligne 4 : Livraison + Date -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium mb-1">🚚 Mode de livraison</label>
      <select name="livraison_mode"
        class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500">
        <option value="a emporter">À emporter</option>
        <option value="a livrer">À livrer</option>
        <option value="service traiteur">Service traiteur</option>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">📅 Date souhaitée</label>
      <input type="datetime-local" name="date_livraison"
        class="w-full p-2 rounded bg-gray-900 border border-gray-600 focus:ring-green-500">
    </div>
  </div>

  <!-- Bouton -->
  <div class="text-center pt-2">
    <button type="submit"
      class="bg-green-600 hover:bg-green-700 transition-colors duration-300 text-white font-bold py-2 px-6 rounded">
      ✅ Valider
    </button>
  </div>
</form>
  </main>
    <!--  Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-auto">
      &copy; 2025 <span class="font-semibold text-white">Lenadelice</span>. Tous droits réservés.
    </footer>

  </div> <!-- /.relative z-10 -->

  <!--  Script JS -->
  <script>
    const prixUnitaire = parseFloat(document.getElementById('prix-unitaire')?.innerText || 0);
    const quantiteInput = document.getElementById('quantite');
    const totalInput = document.getElementById('total');

    function updateTotal() {
      const quantite = parseInt(quantiteInput.value) || 1;
      const total = (quantite * prixUnitaire).toFixed(2);
      totalInput.value = total + ' FCFA';
    }

    quantiteInput.addEventListener('input', updateTotal);
    window.addEventListener('DOMContentLoaded', updateTotal);
  </script>

</body>
</html>
