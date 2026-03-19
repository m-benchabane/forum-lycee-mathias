<?php
session_start();
include('connexion.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: connexionmembre.php');
    exit();
}

$idRub = isset($_GET['idRub']) ? (int)$_GET['idRub'] : 0;
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titreArt = trim($_POST['titreArt']);
    $contenuArt = trim($_POST['contenuArt']);
    $idRub = (int)$_GET['idRub'];

    if (empty($titreArt) || empty($contenuArt) || empty($idRub)) {
        $error_message = "Tous les champs doivent être remplis.";
    } else {
        try {
            $stmt = $cnn->prepare("INSERT INTO article (titreArt, contenuArt, dateArt, idMemb, idRub) 
                                   VALUES (:titreArt, :contenuArt, NOW(), :idMemb, :idRub)");

            $stmt->bindParam(':titreArt', $titreArt);
            $stmt->bindParam(':contenuArt', $contenuArt);
            $stmt->bindParam(':idMemb', $_SESSION['user_id']);
            $stmt->bindParam(':idRub', $idRub);

            $stmt->execute();

            header('Location: rubrique.php?idRub=' . $idRub);
            exit();
        } catch (PDOException $e) {
            $error_message = "Erreur lors de l'ajout de l'article : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="main-content">
        <section class="add-article-container">
            <h2>Ajouter un article</h2>

            <?php if ($error_message): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="ajouter_article.php?idRub=<?php echo $idRub; ?>" method="POST">
                <div class="form-group">
                    <label for="titreArt">Titre :</label>
                    <input type="text" name="titreArt" id="titreArt" required>
                </div>

                <div class="form-group">
                    <label for="contenuArt">Contenu :</label>
                    <textarea name="contenuArt" id="contenuArt" required></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="submit-button">Ajouter l'article</button>
                </div>
            </form>

            <div class="back-link">
                <a href="rubrique.php?idRub=<?php echo $idRub; ?>">Retour à la rubrique</a>
            </div>
        </section>
    </main>
</body>
</html>
