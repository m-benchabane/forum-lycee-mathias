<?php

include('connexion.php');  

$stmtArticles = $cnn->query("SELECT COUNT(*) FROM `article`");
$totalArticles = $stmtArticles->fetchColumn();
$stmtMessages = $cnn->query("SELECT COUNT(*) FROM `reponse`");
$totalMessages = $stmtMessages->fetchColumn();

$stmtMembres = $cnn->query("SELECT COUNT(*) FROM `membre`");
$totalMembres = $stmtMembres->fetchColumn();

$stmtRecentMembre = $cnn->query("SELECT idMemb, nomMemb, dateIns FROM `membre` ORDER BY dateIns DESC LIMIT 1");
$recentMembre = $stmtRecentMembre->fetch(PDO::FETCH_ASSOC);
$idRecentMembre = $recentMembre['idMemb'];
$nomRecentMembre = $recentMembre['nomMemb'];
$dateInsRecentMembre = $recentMembre['dateIns'];

// Générer l'avatar basé sur la première lettre du nom du membre
$firstLetter = strtoupper(substr($nomRecentMembre, 0, 1)); // Première lettre du nom
?>

<section class="statistics">
    <h2>Statistiques</h2>
    <div class="stats2Colonnes">
        <div class="stats-category">
            <h3>Statistiques des Forums</h3>
            <p>Total des articles: <?php echo $totalArticles; ?></p>
            <p>Total des messages: <?php echo $totalMessages; ?></p>
        </div>
        <div class="stats-category">
            <h3>Statistiques des Membres</h3>
            <p>Total des membres: <?php echo $totalMembres; ?></p>
            <p>Membre le plus récent: 
                <b>
                    <!-- Affichage de l'avatar et du nom du membre -->
                    <div class="avatar">
                        <span class="avatar-letter"><?php echo $firstLetter; ?></span>
                    </div>
                    <?php 
                    if ($article['typeMemb']==0) {
                        $couleur="red";
                    } else if ($article['typeMemb']==1) {
                        $couleur="blue";
                    } else {
                        $couleur="black";
                    }
                    echo '<span style="color:'.$couleur.'; font-weight:bold;">'.htmlspecialchars($nomRecentMembre).'</span>'; 
                    ?><br> 
                    (inscrit depuis le <?php echo date("d/m/Y",strtotime($dateInsRecentMembre)); ?>)
                </b>
            </p>
        </div>
    </div>

    <!-- Ajout du lien vers la charte dans la section des statistiques -->
    <div class="charte-link">
        <p><a href="charte.html" target="_blank">Lire notre charte du forum</a></p>
    </div>   
</section>
