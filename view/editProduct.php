<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/connect_db.php';
require_once '../models/productManager.php';


$productManager = new ProductManager();


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $p = $productManager->getById($id); 
    

    if (!$p) {
        die("Erreur : Maillot introuvable.");
    }
} else {
    header("Location: catalogue.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Maillot - ESHOP</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <div class="container">
        <h2>Modifier le Maillot : <?= htmlspecialchars($p['nom']) ?></h2>

        <form action="../controllers/editProductController.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            
            <input type="hidden" name="old_image_url" value="<?= $p['image_url'] ?>">

            <label>Nom du Maillot :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($p['nom']) ?>" required>

            <label>Prix (DT) :</label>
            <input type="number" step="0.01" name="prix" value="<?= $p['prix'] ?>" required>

            <label>Catégorie (ID) :</label>
            <input type="number" name="category_id" value="<?= $p['category_id'] ?>" required>

            <label>Image actuelle :</label>
            <div class="current-img">
                <img src="images of products/<?= $p['image_url'] ?>" width="150" style="border-radius: 8px; margin-bottom: 10px;">
            </div>

            <label>Remplacer l'image (laisser vide pour garder l'actuelle) :</label>
            <input type="file" name="image_maillot" accept="image/*">

            <button type="submit" name="submit">Enregistrer les modifications</button>
        </form>
        
        <br>
        <a href="catalogue.php">⬅ Annuler et revenir au catalogue</a>
    </div>
</body>
</html>