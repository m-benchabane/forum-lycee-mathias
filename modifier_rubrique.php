<?php
session_start();
include('connexion.php');
include('entete.php');

// Récupère l'idRub passé par GET si présent
$idRub = isset($_GET['idRub']) ? (int)$_GET['idRub'] : null;

// Récupérer toutes les rubriques pour la liste déroulante
$stmt = $cnn->prepare("SELECT * FROM rubrique");
$stmt->execute();
$rubriques = $stmt->fetchAll();

// Si une rubrique est sélectionnée, on récupère ses infos
if ($idRub !== null) {
    $stmt = $cnn->prepare("SELECT * FROM rubrique WHERE idRub = ?");
    $stmt->execute([$idRub]);
    $rubriqueSelectionnee = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une rubrique</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="main-content">
        <h1>Modifier une rubrique</h1>

        <!-- Liste déroulante pour choisir la rubrique -->
        <form method="GET" action="modifier_rubrique.php">
            <label for="idRub">Choisir une rubrique :</label>
            <select name="idRub" id="idRub" onchange="this.form.submit()">
                <option value="">-- Sélectionner une rubrique --</option>
                <?php foreach ($rubriques as $rub): ?>
                    <option value="<?php echo $rub['idRub']; ?>" <?php if ($idRub == $rub['idRub']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($rub['nomRub']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if (!empty($rubriqueSelectionnee)): ?>
            <!-- Formulaire de modification -->
            <form method="POST" action="admin.php">
                <input type="hidden" name="idRub" value="<?php echo $rubriqueSelectionnee['idRub']; ?>">

                <label for="nomRub">Nom de la rubrique :</label>
                <input type="text" name="nomRub" id="nomRub" value="<?php echo htmlspecialchars($rubriqueSelectionnee['nomRub']); ?>" required>

                <label for="descRub">Description :</label>
                <textarea name="descRub" id="descRub" required><?php echo htmlspecialchars($rubriqueSelectionnee['descRub']); ?></textarea>

                <button type="submit" name="updateRubrique">Mettre à jour</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
