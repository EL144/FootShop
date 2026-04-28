<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - ESHOP</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <div class="container">
        <form action="../controllers/authController.php" method="POST">
            <h2>Connexion Admin ⚽</h2>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
                <p style="color: #e74c3c; background: #fadbd8; padding: 10px; border-radius: 5px; text-align: center;">
                    ❌ Email ou mot de passe invalide !
                </p>
            <?php endif; ?>

            <label>Email :</label>
            <input type="email" name="email" required placeholder="saisissez votre email">
            
            <label>Mot de passe :</label>
            <input type="password" name="password" required placeholder="saisissez votre mot de passe">
            
            <button type="submit" name="login">Se connecter</button>
        </form>
    </div>
</body>
</html>