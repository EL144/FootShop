<?php
require_once '../controllers/catalogueProductController.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue des Maillots - ESHOP</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>

    <header>

        <nav class="navbar">
            <div class="logo">Foot<span>Shop</span> ⚽</div>
            <ul class="nav-links">
                <li><a href="catalogue.php">Accueil</a></li>
                
                <ul class="nav-links">
        <?php session_start(); if(isset($_SESSION['username'])): ?> <br>
            <li>Bienvenue, <?= $_SESSION['username'] ?> 👋</li>
            <li><a href="addProduct.php" class="btn-add">➕ Ajouter un Maillot</a></li>
            <li><a href="../controllers/authController.php?action=logout">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="login.php">Connexion</a></li>
        <?php endif; ?>
    </ul>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1 class="page-title">Nos Maillots Disponibles</h1>

        <section class="search-section">
    <form action="catalogue.php" method="GET">
        <input type="text" name="search" placeholder="Rechercher un maillot (ESS, Esperance...)" 
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit" class="btn-search">Rechercher</button>
    </form>
</section>
        <div class="products-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $maillot): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="images of products/<?php echo $maillot['image_url']; ?>" alt="Maillot">
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($maillot['nom']); ?></h3>
                            <p class="category">Ligue : <?php echo htmlspecialchars($maillot['category_name'] ?? 'N/A'); ?></p>
                            <p class="price"><?php echo number_format($maillot['prix'], 2); ?> DT</p>
                            
                            <div class="product-actions">
                                <a href="editProduct.php?id=<?php echo $maillot['id']; ?>" class="btn-edit">Modifier</a>
                                
                                <a href="../controllers/deleteProductController.php?id=<?php echo $maillot['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Voulez-vous vraiment supprimer ce maillot ?')">
                                   Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Aucun maillot trouvé dans le catalogue. 🏟️</p>
                </div>
            <?php endif; ?>
        </div>
        
    </main>

    <footer>
        <p>&copy; 2026 FootShop - Projet Licence Informatique de Gestion</p>
    </footer>

</body>
</html>