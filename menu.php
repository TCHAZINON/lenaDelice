<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu | Lenadelice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative flex flex-col min-h-screen bg-gray-100 text-gray-800">

  <!-- Image de fond -->
  <div class="absolute inset-0 z-0">
    <img src="index/arriere.jpg" alt="Fond culinaire"
         class="w-full h-full object-cover blur-sm brightness-50" />
  </div>

<header class="relative z-10 bg-gray-800 text-white p-4">
    <h1 class="text-center text-2xl font-bold">Menu Lenadelice</h1>
  </header>

<main class="relative z-10 flex-grow container mx-auto p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php
      $plats = $pdo->query("SELECT * FROM plats")->fetchAll(PDO::FETCH_ASSOC);
      foreach ($plats as $plat): ?>
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
<div class="aspect-w-4 aspect-h-3">
  <img src="cuisine/<?= htmlspecialchars($plat['image']) ?>" alt="<?= htmlspecialchars($plat['nom']) ?>" class="w-full h-full object-cover rounded-t-xl">
</div>            <h2 class="text-xl font-bold"><?= htmlspecialchars($plat['nom']) ?></h2>
            <p class="text-sm text-gray-600"><?= nl2br(htmlspecialchars($plat['description'])) ?></p>
            <p class="text-lg text-green-600 font-semibold mt-2"><?= number_format($plat['prix'], 2) ?> FCFA</p>
            <a href="commande.php?plat=<?= $plat['id'] ?>" class="inline-block mt-3 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Commander</a>
          </div>
        </div>
    <?php endforeach; ?>
  </main>

 <!-- Footer -->
<footer class="relative z-10 bg-gray-900 text-gray-300 text-center py-6 mt-auto">
  <p class="text-sm sm:text-base tracking-wide">
    &copy; 2025 <span class="font-semibold text-white">Lenadelice</span>. Tous droits réservés.
  </p>
</footer>


  <script>
  tailwind.config = {
    theme: {
      extend: {},
    },
    plugins: [tailwindcssAspectRatio],
  }
</script>
<script src="https://cdn.tailwindcss.com?plugins=aspect-ratio"></script>

</body>
</html>
