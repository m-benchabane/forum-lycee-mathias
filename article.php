<?php
session_start();
include('connexion.php');
include('entete.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: connexionmembre.php');
    exit();
}

$idArt = isset($_GET['idArt']) ? (int)$_GET['idArt'] : 0;

// Récupérer l'article
$resultatArticle = $cnn->prepare("SELECT * FROM article WHERE idArt = :idArt");
$resultatArticle->bindParam(':idArt', $idArt, PDO::PARAM_INT);
$resultatArticle->execute();
$article = $resultatArticle->fetch();

// Vérifier si l'utilisateur est admin ou modérateur (typeMemb != 2)
$isModerator = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $cnn->prepare("SELECT typeMemb FROM membre WHERE idMemb = :idMemb");
    $stmt->bindParam(':idMemb', $_SESSION['user_id']);
    $stmt->execute();
    $membre = $stmt->fetch();

    if ($membre && $membre['typeMemb'] != 2) {
        $isModerator = true;
    }
}

// Suppression d'article
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deleteArticle'])) {
    if ($isModerator) {
        try {
            $stmt = $cnn->prepare("DELETE FROM article WHERE idArt = :idArt");
            $stmt->bindParam(':idArt', $idArt, PDO::PARAM_INT);
            $stmt->execute();

            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            $error_message = "Erreur lors de la suppression de l'article : " . $e->getMessage();
        }
    }
}

// Suppression d'une réponse
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deleteReponse'])) {
    $idRep = (int)$_POST['idRep'];

    if ($isModerator) {
        try {
            $stmt = $cnn->prepare("DELETE FROM reponse WHERE idRep = :idRep");
            $stmt->bindParam(':idRep', $idRep, PDO::PARAM_INT);
            $stmt->execute();

            header('Location: article.php?idArt=' . $idArt);
            exit();
        } catch (PDOException $e) {
            $error_message = "Erreur lors de la suppression de la réponse : " . $e->getMessage();
        }
    }
}

// Récupérer les réponses
$resultatReponses = $cnn->prepare("SELECT r.*, m.nomMemb FROM reponse r
                                   JOIN membre m ON r.idMemb = m.idMemb
                                   WHERE r.idArt = :idArt
                                   ORDER BY r.daterRep DESC");

$resultatReponses->bindParam(':idArt', $idArt, PDO::PARAM_INT);
$resultatReponses->execute();

// Ajout de réponse
$error_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contenuRep'])) {
    $contenuRep = trim($_POST['contenuRep']);

    if (empty($contenuRep)) {
        $error_message = "Le contenu de la réponse ne peut pas être vide.";
    } else {
        try {
            $stmt = $cnn->prepare("INSERT INTO reponse (idMemb, idArt, contenuRep) 
                                   VALUES (:idMemb, :idArt, :contenuRep)");

            $stmt->bindParam(':idMemb', $_SESSION['user_id']);
            $stmt->bindParam(':idArt', $idArt);
            $stmt->bindParam(':contenuRep', $contenuRep);

            $stmt->execute();

            header('Location: article.php?idArt=' . $idArt);
            exit();
        } catch (PDOException $e) {
            $error_message = "Erreur lors de l'ajout de la réponse : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <section class="article-section">
            <h2><?php echo $article['titreArt']; ?></h2>
            <p><strong>Date :</strong> <?php echo $article['dateArt']; ?></p>
            <p><?php echo nl2br($article['contenuArt']); ?></p>

            <?php if ($error_message): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <button id="replyButton" class="reply-button">Répondre</button>

            <div id="replyForm" class="reply-form" style="display: none;">
                <h3>Votre réponse :</h3>
                <form action="article.php?idArt=<?php echo $idArt; ?>" method="POST">
                    <textarea name="contenuRep" id="contenuRep" required></textarea>
                    <button type="submit" class="submit-button">Soumettre la réponse</button>
                </form>
            </div>

            <h3>Réponses</h3>
            <?php while ($reponse = $resultatReponses->fetch()): ?>  
                <div class="response">
                    <p>
                        <strong>
                            <div class="user-avatar">
                                <span class="avatar-letter"><?php echo strtoupper(substr($reponse['nomMemb'], 0, 1)); ?></span>
                            </div>
                            <?php echo htmlspecialchars($reponse['nomMemb']); ?>
                        </strong>
                        a répondu le <?php echo date("d/m/Y H:i", strtotime($reponse['daterRep'])); ?>
                    </p>

                    <p><?php echo nl2br($reponse['contenuRep']); ?></p>

                    <?php if ($isModerator): ?>
                        <form method="POST" onsubmit="return confirm('Supprimer cette réponse ?');">
                            <input type="hidden" name="idRep" value="<?php echo $reponse['idRep']; ?>">
                            <button type="submit" name="deleteReponse" class="delete-button">Supprimer la réponse</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>

            <?php if ($isModerator): ?>
                <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                    <button type="submit" name="deleteArticle" class="delete-button">Supprimer l'article</button>
                </form>
            <?php endif; ?>
        </section>
    </main>
    <?php include("pieddepage.php"); ?>
    <script>
        document.getElementById('replyButton').addEventListener('click', function () {
            var replyForm = document.getElementById('replyForm');
            replyForm.style.display = (replyForm.style.display === 'none') ? 'block' : 'none';
        });
    </script>
</body>
</html>
