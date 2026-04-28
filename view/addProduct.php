<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirige vers login si pas connecté
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Maillot - ESHOP</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <div class="container">
        <h2>Ajouter un Nouveau Maillot ⚽</h2>
        
        <form action="../controllers/addProductController.php" method="POST" enctype="multipart/form-data">
            
            <label>Nom du Maillot :</label>
            <input type="text" name="nom" required placeholder="ex: Maillot Tunisie 2026">

            <label>Prix (DT) :</label>
            <input type="number" step="0.01" name="prix" required>

            <label>Ligue (1/2/3) :</label>
            <input type="number" name="category_id" required>

            <label>Image du Maillot :</label>
            <input type="file" name="image_maillot" accept="image/*" required>

            <button type="submit" name="submit">Enregistrer le Maillot</button>
        </form>
        
        <a href="catalogue.php">⬅ Retour au Catalogue</a>
    </div>
</body>
</html>