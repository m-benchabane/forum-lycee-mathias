<?php
session_start();

// Vérifie si l'utilisateur est connecté et si c'est un administrateur (typeMemb = 0)
if (!isset($_SESSION['user_id']) || $_SESSION['typeMemb'] != 0) {
    // Redirige l'utilisateur vers la page d'accueil si ce n'est pas un administrateur
    header("Location: index.php"); 
    exit();
}

include('connexion.php');
include('entete.php');

// Traitement des actions admin pour gérer les utilisateurs
if (isset($_GET['setRole'])) {
    $userId = $_GET['setRole'];
    $newRole = $_GET['role'];

    // Mettre à jour le rôle de l'utilisateur
    $stmt = $cnn->prepare("UPDATE membre SET typeMemb = ? WHERE idMemb = ?");
    $stmt->execute([$newRole, $userId]);

    header("Location: admin.php");
    exit();
}

if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];
    // Supprimer un utilisateur
    $stmt = $cnn->prepare("DELETE FROM membre WHERE idMemb = ?");
    $stmt->execute([$userId]);
    header("Location: admin.php");
    exit();
}

// Traitement des actions admin pour gérer les rubriques
if (isset($_POST['addRubrique'])) {
    $nomRub = $_POST['nomRub'];
    $descRub = $_POST['descRub'];
    $cat = $_POST['cat']; // Récupération de la catégorie choisie

    // Vérification que les champs ne sont pas vides
    if (!empty($nomRub) && !empty($descRub) && !empty($cat)) {
        // Insertion de la nouvelle rubrique dans la base de données
        $stmt = $cnn->prepare("INSERT INTO rubrique (nomRub, descRub, idCat) VALUES (?, ?, ?)");
        $stmt->execute([$nomRub, $descRub, $cat]);

        // Rediriger pour afficher la rubrique ajoutée
        header("Location: admin.php");
        exit();
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}

if (isset($_GET['deleteRub'])) {
    $idRub = $_GET['deleteRub'];

    // Supprimer la rubrique de la base de données
    $stmt = $cnn->prepare("DELETE FROM rubrique WHERE idRub = ?");
    $stmt->execute([$idRub]);

    // Rediriger vers la page admin après suppression
    header("Location: admin.php");
    exit();
}

if (isset($_POST['updateRubrique'])) {
    $idRub = $_POST['idRub'];
    $nomRub = $_POST['nomRub'];
    $descRub = $_POST['descRub'];

    // Mise à jour de la rubrique dans la base de données
    $stmt = $cnn->prepare("UPDATE rubrique SET nomRub = ?, descRub = ? WHERE idRub = ?");
    $stmt->execute([$nomRub, $descRub, $idRub]);

    // Rediriger vers la page admin après modification
    header("Location: admin.php");
    exit();
}

// Récupérer tous les utilisateurs
$stmt = $cnn->prepare("SELECT * FROM membre");
$stmt->execute();
$users = $stmt->fetchAll();

// Récupérer toutes les rubriques
$stmt = $cnn->prepare("SELECT * FROM rubrique");
$stmt->execute();
$rubriques = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Forum du BTS</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <!-- Code de l'en-tête ici -->
    </header>

    <main class="main-content">
        <div class="admin-container">
            <h1>Administration du Forum</h1>

            <!-- Tableau des utilisateurs -->
            <h2>Gestion des utilisateurs</h2>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['idMemb']); ?></td>
                            <td><?php echo htmlspecialchars($user['nomMemb']); ?></td>
                            <td>
                                <?php 
                                    if ($user['typeMemb'] == 0) {
                                        echo 'Administrateur';
                                    } elseif ($user['typeMemb'] == 1) {
                                        echo 'Modérateur';
                                    } else {
                                        echo 'Utilisateur';
                                    }
                                ?>
                            </td>
                            <td class="action-buttons">
                                <!-- Actions en fonction du rôle de l'utilisateur -->
                                
                                <!-- Admin button -->
                                <?php if ($user['typeMemb'] != 0): ?>
                                    <a href="admin.php?setRole=<?php echo $user['idMemb']; ?>&role=0" class="admin-button">Administrateur</a>
                                <?php else: ?>
                                    <a class="grayed-out">Administrateur</a>
                                <?php endif; ?>

                                <!-- Moderator button -->
                                <?php if ($user['typeMemb'] != 1): ?>
                                    <a href="admin.php?setRole=<?php echo $user['idMemb']; ?>&role=1" class="moderator-button">Modérateur</a>
                                <?php else: ?>
                                    <a class="grayed-out">Modérateur</a>
                                <?php endif; ?>

                                <!-- User button -->
                                <?php if ($user['typeMemb'] != 2): ?>
                                    <a href="admin.php?setRole=<?php echo $user['idMemb']; ?>&role=2" class="user-button">Utilisateur</a>
                                <?php else: ?>
                                    <a class="grayed-out">Utilisateur</a>
                                <?php endif; ?>

                                <!-- Supprimer bouton (tous les utilisateurs peuvent être supprimés sauf l'administrateur) -->
                                <?php if ($user['typeMemb'] != 0): ?>
                                    <a href="admin.php?delete=<?php echo $user['idMemb']; ?>" class="delete-button"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">Supprimer</a>
                                <?php else: ?>
                                    <a class="grayed-out">Supprimer</a>
                                <?php endif; ?>
                                

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <br><br>
            <!-- Gestion des rubriques -->
            <h2>Gestion des rubriques</h2>
            <?php
              $stmt = $cnn->prepare("SELECT * FROM categorie");
              $stmt->execute();
            ?>
 <section class="signup-form">
            <!-- Formulaire d'ajout de rubrique -->
            <form action="admin.php" method="POST">
                <div class="form-group">
                    <label for="nomRub">Nom de la Rubrique :</label>
                    <input type="text" id="nomRub" name="nomRub" required>
                </div>
                <div class="form-group">
                <label for="cat">Choix de la catégorie :</label>
                    <SELECT name="cat">
                        <?php 
                            while ($categorie = $stmt->fetch()) 
                                echo '<option value="'.$categorie['idCat'].'">'.$categorie['nomCat'].' </option>';
                        ?>
                    </SELECT>
                </div>
                <div class="form-group">
                    <label for="descRub">Description de la Rubrique :</label>
                    <textarea id="descRub" name="descRub" required></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" name="addRubrique">Ajouter une rubrique</button>
                </div>
            </form>
  </section>
            <!-- Affichage des rubriques existantes -->
            <table class="rubric-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom de la Rubrique</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rubriques as $rubrique): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rubrique['idRub']); ?></td>
                            <td><?php echo htmlspecialchars($rubrique['nomRub']); ?></td>
                            <td><?php echo htmlspecialchars($rubrique['descRub']); ?></td>
                            <td class="action-buttons">
    <div class="button-group">
    <a href="modifier_rubrique.php?idRub=<?php echo $rubrique['idRub']; ?>" class="edit-button">Modifier</a>
        <a href="admin.php?deleteRub=<?php echo $rubrique['idRub']; ?>" class="delete-button" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette rubrique ?');">Supprimer</a>
    </div>
</td>


                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Formulaire de modification de rubrique si nécessaire -->
            

        </div>
    </main>

</body>
</html>
