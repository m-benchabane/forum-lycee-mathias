<?php
session_start();
include('connexion.php');

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexionmembre.php");
    exit();
}

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titreArt = trim($_POST['titreArt']);
    $contenuArt = trim($_POST['contenuArt']);
    $idMemb = $_SESSION['user_id'];  // Utilisation de la session avec idMemb

    // Validation des champs
    if (empty($titreArt) || empty($contenuArt)) {
        $error_message = "Tous les champs doivent être remplis.";
    } else {
        // Préparer la requête pour insérer un article dans la base de données
        try {
            $stmt = $cnn->prepare("INSERT INTO article (titreArt, contenuArt, dateArt, idMemb) 
                                   VALUES (:titreArt, :contenuArt, NOW(), :idMemb)");
            $stmt->bindParam(':titreArt', $titreArt);
            $stmt->bindParam(':contenuArt', $contenuArt);
            $stmt->bindParam(':idMemb', $idMemb);

            if ($stmt->execute()) {
                $success_message = "L'article a été publié avec succès.";
            } else {
                $error_message = "Une erreur s'est produite lors de la publication de l'article.";
            }
        } catch (PDOException $e) {
            $error_message = "Erreur de base de données : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier un article</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="main-content">
        <section class="category">
            <h2>Publier un nouvel article</h2>
            <?php if (isset($error_message)): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <?php if (isset($success_message)): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <form action="poster_article.php" method="POST">
                <div class="form-group">
                    <label for="titreArt">Titre de l'article :</label>
                    <input type="text" id="titreArt" name="titreArt" placeholder="Entrez le titre de l'article" required>
                </div>
                <div class="form-group">
                    <label for="contenuArt">Contenu de l'article :</label>
                    <textarea id="contenuArt" name="contenuArt" placeholder="Entrez le contenu de l'article" required></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="submit-button">Publier l'article</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
