<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum du BTS</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="logo-container">
            <img src="forum.png" alt="Logo" class="logo">
            <a class="logoLink" href="index.php"><h1 class="site-name">Forum du BTS SIO</h1></a>
        </div>
        <div class="auth-container">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php 
                    $firstLetter = strtoupper(substr($_SESSION['user_name'], 0, 1)); 
                ?>

                <div class="user-info">
                    <div class="avatar">
                        <span class="avatar-letter"><?php echo $firstLetter; ?></span>
                    </div>
                    <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        <a href="deconnexion.php" class="auth-link login-link">Se déconnecter</a>
                    </p>
                    
                    <!-- Affichage du bouton admin seulement si le typeMemb est égal à 0 -->
                    <?php if (isset($_SESSION['typeMemb']) && $_SESSION['typeMemb'] == 0): ?>
                        <a href="admin.php" class="auth-link admin-link">Admin</a>
                    <?php endif; ?>

                </div>
            <?php else: ?>
                <a href="connexionmembre.php" class="auth-link login-link">Se connecter</a>
                <a href="inscriptionmembre.php" class="auth-link register-link">S'inscrire</a>
            <?php endif; ?>
        </div>
    </header>
    <main class="main-content">
