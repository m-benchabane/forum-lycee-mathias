<?php
include('entete.php'); 
include('connexion.php');

$isUserLoggedIn = isset($_SESSION['user_id']);

if (isset($_GET['idRub'])) {
    $idRub = (int)$_GET['idRub']; 

    $resultatRubrique = $cnn->prepare("SELECT * FROM rubrique WHERE idRub = :idRub");
    $resultatRubrique->bindParam(':idRub', $idRub, PDO::PARAM_INT);
    $resultatRubrique->execute();
    $rubrique = $resultatRubrique->fetch();

    $resultatArticles = $cnn->prepare("SELECT a.*, m.nomMemb, typeMemb FROM article a 
                                  JOIN membre m ON a.idMemb = m.idMemb 
                                  WHERE a.idRub = :idRub 
                                  ORDER BY a.dateArt DESC");

    $resultatArticles->bindParam(':idRub', $idRub, PDO::PARAM_INT);
    $resultatArticles->execute();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rubrique</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <section class="category">
            <?php if ($rubrique): ?>
                <h2><?php echo $rubrique['nomRub']; ?></h2>
            <?php endif; ?>

            <?php if ($isUserLoggedIn): ?>
                <center><a href="ajouter_article.php?idRub=<?php echo $idRub; ?>" class="register-link ajouter">Ajouter un article</a></center>
            <?php endif; ?>

            <?php while ($article = $resultatArticles->fetch()): ?>
                <?php
                $resultatCountResponses = $cnn->prepare("SELECT COUNT(*) FROM reponse WHERE idArt = :idArt");
                $resultatCountResponses->bindParam(':idArt', $article['idArt'], PDO::PARAM_INT);
                $resultatCountResponses->execute();
                $responseCount = $resultatCountResponses->fetchColumn(); // Nombre de réponses pour cet article
                ?>

                <div class="subcategory">
                    <h3 class="article-desc">
                        <a href="article.php?idArt=<?php echo $article['idArt']; ?>" class="rubrique-link">
                            <?php echo $article['titreArt']; ?>
                        </a>
                    </h3>
                    <p class="article-count"> 
    <?php echo $responseCount; ?> <br> réponse<?php echo ($responseCount > 1) ? 's' : ''; ?>
</p>

<p class="article-membre">
    <strong>Par :
    <?php 
    if ($article['typeMemb']==0)          $couleur="red";
    else   if ($article['typeMemb']==1)   $couleur="blue";
           else                           $couleur="black";
           echo '<span style="color:'.$couleur.'; font-weight:bold;">'.htmlspecialchars($article['nomMemb']).'</span>'; ?><br>
    <strong>Date :</strong> <?php echo date("d/m/Y H:i", strtotime($article['dateArt'])); ?>
</p>

<!-- Ajout de l'avatar avec la lettre du dernier auteur -->
<div class="user-avatar">
    <span class="avatar-letter"><?php echo strtoupper(substr($article['nomMemb'], 0, 1)); ?></span>
</div>




                </div>
            <?php endwhile; ?>
        </section>

        <?php include("pieddepage.php");?>
    </main>
</body>
</html>
