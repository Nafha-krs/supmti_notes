<?php
session_start();
require_once('includes/config.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        if ($utilisateur['role'] === 'professeur') {
            $_SESSION['nom'] = $utilisateur['nom'];
            $_SESSION['role'] = $utilisateur['role'];
            header('Location: espace_professeur.php');
            exit();
        } else {
            $erreur = "Seuls les professeurs peuvent se connecter ici.";
        }
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Professeur</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="container">
    <div class="left">
        <h1>Bienvenue Dans<br>Votre Espace<br><span>Professeur</span></h1>
    </div>

    <div class="right">
        <form method="post" class="form">
            <img src="images/logo2.jpg" alt="Logo" class="logo">

            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

            <div class="bottom-links">
                <a href="forgot_password.php">Mot de passe oublié?</a>
                <a href="register.php">S'inscrire</a>
            </div>
            
            <?php if (isset($erreur)) echo "<p class='error'>$erreur</p>"; ?>

            <button type="submit" name="login">Connexion</button>
        </form>
    </div>
</div>

</body>
</html>