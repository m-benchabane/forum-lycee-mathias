<?php
include('connexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];


    if (empty($username) || empty($prenom) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error_message = "Tous les champs doivent être remplis.";
    } elseif ($password !== $confirmPassword) {
        $error_message = "Les mots de passe ne correspondent pas.";
    } else {
        try {

            $resultat = $cnn->prepare("INSERT INTO membre (nomMemb, prenomMemb, idMemb, mdpMemb) 
                                       VALUES (?, ?, ?, ?)");
            $resultat->execute([$username, $prenom, $email, $password]); 
            $success_message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        } catch (PDOException $e) {
            $error_message = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="logo-container">
            <img src="forum.png" alt="Logo" class="logo">
            <h1 class="site-name">Forum du BTS SIO</h1>
        </div>
        <div class="auth-container">
            <a href="index.php" class="auth-link">Retour à l'accueil</a>
        </div>
    </header>
    <main class="main-content">
        <section class="signup-form">
            <h2>Inscription</h2>
            <?php if (isset($error_message)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            <?php if (isset($success_message)): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur :</label>
                    <input type="text" id="username" name="username" placeholder="Choisissez un nom d'utilisateur" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom :</label> 
                    <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom" required>
                </div>
                <div class="form-group">
                    <label for="email">Adresse e-mail :</label>
                    <input type="email" id="email" name="email" placeholder="Entrez votre adresse e-mail" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" placeholder="Choisissez un mot de passe" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirmez le mot de passe :</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirmez votre mot de passe" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="submit-button">S'inscrire</button>
                </div>
                <div class="signup-link">
                    <p>Vous avez déjà un compte ? <a href="connexionmembre.php">Connectez-vous ici</a>.</p>
                </div>
            </form>

            <!-- Lien vers la charte -->
            <div class="charte-link">
                <p>En vous inscrivant, vous acceptez notre <a href="charte.html" target="_blank">charte du forum</a>.</p>
            </div>
        </section>
    </main>
</body>
</html>
