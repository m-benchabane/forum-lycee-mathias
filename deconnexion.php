<?php
session_start();  // Démarre la session

// Supprimer toutes les variables de session
session_unset();  

// Détruire la session
session_destroy();  

// Redirige l'utilisateur vers la page de connexion
header("Location: index.php");
exit();
?>
