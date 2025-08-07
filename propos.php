<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>À propos — LenaDelice</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <meta name="theme-color" content="#1f2937" />
</head>

<body class="bg-gray-900 text-white relative">

  <!-- Image de fond -->
  <div class="fixed inset-0 z-0">
    <img src="index/arriere.jpg" alt="Fond cuisine"
         class="w-full h-full object-cover opacity-30 blur-sm scale-105" />
  </div>

  <!-- Contenu principal -->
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
            <a href="apropos.php" class="text-green-400 hover:text-green-300 px-3 py-2 text-sm">À propos</a>
            <a href="https://wa.me/228XXXXXXXX" target="_blank" class="text-green-400 hover:text-green-300 px-3 py-2 text-sm">WhatsApp</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Section À propos -->
    <main class="max-w-3xl mx-auto p-6 mt-10 mb-16 bg-gray-800 rounded-lg shadow-lg space-y-6">
      <h1 class="text-3xl font-bold text-yellow-400">👩‍🍳 À propos de LenaDelice</h1>

      <p class="text-gray-200 leading-relaxed">
        LenaDelice est bien plus qu’un service de livraison — c’est une passion pour la cuisine maison, un amour pour les saveurs authentiques, et un engagement envers la satisfaction de chaque client.
      </p>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-gray-900 p-4 rounded-lg shadow-md">
          <h2 class="text-xl font-semibold text-green-400 mb-2">🌿 Notre mission</h2>
          <p class="text-gray-300 text-sm">
            Offrir des plats savoureux, faits avec des ingrédients frais, livrés avec soin et ponctualité. Chaque commande est préparée comme si c’était pour notre propre famille.
          </p>
        </div>
        <div class="bg-gray-900 p-4 rounded-lg shadow-md">
          <h2 class="text-xl font-semibold text-green-400 mb-2">📍 Où nous trouver</h2>
          <p class="text-gray-300 text-sm">
            Basés à Lomé, nous livrons dans toute la région Maritime. Contactez-nous pour des événements, des commandes spéciales ou juste pour vous faire plaisir !
          </p>
        </div>
      </div>

      <div class="text-center mt-8">
        <a href="menu.php" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-6 py-3 rounded-full transition">
          🍽️ Découvrir notre menu
        </a>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-6">
      <p class="text-sm tracking-wide">
        &copy; 2025 <span class="font-semibold text-white">Lenadelice</span>. Tous droits réservés.
      </p>
    </footer>

  </div>
</body>
</html>