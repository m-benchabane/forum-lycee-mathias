<?php
include('connexion.php');

// Récupérer les rubriques
$rubriques = $cnn->query("SELECT * FROM rubrique")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test Rubriques</title>
</head>
<body>
    <h2>Liste déroulante des rubriques</h2>

    <form method="get" action="">
        <label for="idRub">Choisissez une rubrique :</label>
        <select name="idRub" id="idRub">
            <?php foreach ($rubriques as $rub): ?>
                <option value="<?= $rub['idRub'] ?>">
                    <?= htmlspecialchars($rub['nomRub']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</body>
</html>
