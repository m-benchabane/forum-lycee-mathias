<?php
session_start();

include('connexion.php');

$error_message = '';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idMemb = isset($_POST['idMemb']) ? trim($_POST['idMemb']) : '';  
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($idMemb) || empty($password)) {
        $error_message = "Tous les champs doivent être remplis.";
    } else {
        try {
            // Prépare la requête pour vérifier les identifiants
            $stmt = $cnn->prepare("SELECT * FROM membre WHERE idMemb = ? AND mdpMemb = ?");
            $stmt->execute([$idMemb, $password]);
            $user = $stmt->fetch();

            if ($user) {
                // Si l'utilisateur est trouvé, on le connecte
                $_SESSION['user_id'] = $user['idMemb'];
                $_SESSION['user_name'] = $user['nomMemb'];
                $_SESSION['typeMemb'] = $user['typeMemb'];  // On ajoute le typeMemb à la session

                // Redirige l'utilisateur vers la page d'accueil
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Identifiants incorrects.";
            }
        } catch (PDOException $e) {
            $error_message = "Erreur de connexion : " . $e->getMessage();
        }
    }
}
include('entete.php');
?>

<main class="main-content">
    <section class="login-form">
        <h2>Connexion</h2>
        <?php if (isset($error_message) && $error_message != '') { echo "<div class='error-message'>$error_message</div>"; } ?>
        <form action="connexionmembre.php" method="POST">
            <div class="form-group">
                <label for="idMemb">ID Membre :</label>
                <input type="text" id="idMemb" name="idMemb" placeholder="Entrez votre ID membre" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
            <div class="form-group">
                <button type="submit" class="submit-button">Se connecter</button>
            </div>
        </form>

        <div class="signup-link">
            <p>Vous n'avez pas encore de compte ? <a href="inscriptionmembre.php">Inscrivez-vous ici</a>.</p>
        </div>
    </section>
</main>
</body>
</html>
