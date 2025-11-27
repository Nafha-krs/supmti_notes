<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'professeur') {
    header('Location: login.php');
    exit();
}

$nom = isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : "Utilisateur";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Professeur</title>
    <link rel="stylesheet" href="login1.css">
</head>
<body>
    <div class="container" style="margin-top:60px; text-align:center;">
        <h2>Bienvenue dans l’espace professeur, <?php echo $nom; ?> !</h2>
        <a href="logout.php" style="display:inline-block; margin-top:20px; color:#007C8C; font-weight:bold;">Se déconnecter</a>
    </div>
</body>
</html>