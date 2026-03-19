<?php
include('entete.php');
include('connexion.php');



$idCats = [1, 2, 3];  

$isUserLoggedIn = isset($_SESSION['user_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

?>

<?php
foreach ($idCats as $idCat) {
    $resultat = $cnn->prepare("SELECT * FROM categorie WHERE idCat = :idCat");
    $resultat->bindParam(':idCat', $idCat, PDO::PARAM_INT);
    $resultat->execute();
    $categorie = $resultat->fetch();
    $resultatRubriques = $cnn->prepare("SELECT * FROM rubrique WHERE idCat = :idCat");
    $resultatRubriques->bindParam(':idCat', $idCat, PDO::PARAM_INT);
    $resultatRubriques->execute();
?>

<section class="category">
    <?php if ($categorie): ?>
        <h2><?php echo $categorie['nomCat']; ?></h2>
        
    <?php endif; ?>

    <?php 
    while ($rubrique = $resultatRubriques->fetch()) :

        $resultatCount = $cnn->prepare("SELECT COUNT(*) FROM article WHERE idRub = :idRub");
        $resultatCount->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
        $resultatCount->execute();
        $count = $resultatCount->fetchColumn(); 


        $resultatArticle = $cnn->prepare("SELECT a.*, m.nomMemb, typeMemb FROM article a
                                  JOIN membre m ON a.idMemb = m.idMemb
                                  WHERE a.idRub = :idRub
                                  ORDER BY a.dateArt DESC LIMIT 1");

        $resultatArticle->bindParam(':idRub', $rubrique['idRub'], PDO::PARAM_INT);
        $resultatArticle->execute();
        $article = $resultatArticle->fetch();

        $resultatReponsesCount = $cnn->prepare("SELECT COUNT(*) FROM reponse WHERE idArt = :idArt");
        $resultatReponsesCount->bindParam(':idArt', $article['idArt'], PDO::PARAM_INT);
        $resultatReponsesCount->execute();
        $responseCount = $resultatReponsesCount->fetchColumn();

 
        $rubriqueUrl = "rubrique.php?idRub=" . urlencode($rubrique['idRub']); 
    ?>
        <div class="subcategory">
            <div class="article-desc">
                <h3 class="subcategory-title">
                    <a href="<?php echo $rubriqueUrl; ?>" class="rubrique-link">
                        <?php echo $rubrique['nomRub']; ?>
                    </a>
                </h3>

                
                <p class="subcategory-desc"><?php echo $rubrique['descRub']; ?></p>
            </div>
            <p class="article-count">
    <?php echo $count; ?> <br>message<?php echo ($count > 1) ? 's' : ''; ?>
</p>

<p class="article-membre">
    <?php
        $maxTitleLength = 30;
        $shortTitle = (strlen($article['titreArt']) > $maxTitleLength) ? substr($article['titreArt'], 0, $maxTitleLength) . '...' : $article['titreArt'];
        echo '<span class="titre-article">' . htmlspecialchars($shortTitle) . '</span>';
    ?>
    <br>
    Par <?php 
    if ($article['typeMemb']==0)          $couleur="red";
    else   if ($article['typeMemb']==1)   $couleur="blue";
           else                           $couleur="black";
    echo '<span style="color:'.$couleur.'; font-weight:bold;">'.htmlspecialchars($article['nomMemb']).'</span>'; ?><br>
    Le <?php echo date("d/m/Y H:i", strtotime($article['dateArt'])); ?>
</p>

<!-- Ajout de l'avatar -->
<div class="user-avatar">
    <span class="avatar-letter"><?php echo strtoupper(substr($article['nomMemb'], 0, 1)); ?></span>
</div>



        </div>
    <?php endwhile; ?>
</section>
<?php
    $resultat->closeCursor();
    $resultatRubriques->closeCursor();
}
?>

<?php include("pieddepage.php"); ?>
</main>
</body>
</html>



