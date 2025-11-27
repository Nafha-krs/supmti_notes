<?php
require_once('includes/config.php');
session_start();

$message = "";
$step = 1;

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $code = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;

        $to = $email;
        $subject = "Votre code de réinitialisation";
        $body = "Bonjour,\n\nVotre code de réinitialisation est : $code\n\nMerci.";
        $headers = "From: noreply@votresite.com\r\n";
        if (mail($to, $subject, $body, $headers)) {
            $message = "<span style='color:green;'>Un code de réinitialisation a été envoyé à votre email.</span>";
        } else {
            $message = "<span style='color:red;'>Erreur lors de l'envoi de l'email. Veuillez réessayer plus tard.</span>";
        }
        $step = 2;
    } else {
        $message = "<span style='color:red;'>Aucun compte trouvé avec cet email.</span>";
    }
}

if (isset($_POST['code'])) {
    if ($_POST['code'] == $_SESSION['reset_code']) {
        $message = "<span style='color:green;'>Code correct. Vous pouvez maintenant réinitialiser votre mot de passe.</span>";
        $step = 3;
    } else {
        $message = "<span style='color:red;'>Code incorrect. Veuillez réessayer.</span>";
        $step = 2;
    }
}

if (isset($_POST['new_password'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $email = $_SESSION['reset_email'];
    $stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe = ? WHERE email = ?");
    $stmt->execute([$new_password, $email]);
    $message = "<span style='color:green;'>Votre mot de passe a été réinitialisé avec succès !</span>";
    session_unset();
    $step = 4;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="container">
    <div class="right">
        <h2>Mot de passe oublié</h2>
        <?php if ($message) echo "<div style='margin-bottom:20px;'>$message</div>"; ?>

        <?php if ($step == 1): ?>
            <form method="post">
                <input type="email" name="email" placeholder="Votre e-mail" required>
                <button type="submit">Envoyer</button>
            </form>
        <?php elseif ($step == 2): ?>
            <form method="post">
                <input type="text" name="code" placeholder="Code reçu par e-mail" required>
                <button type="submit">Vérifier le code</button>
            </form>
        <?php elseif ($step == 3): ?>
            <form method="post">
                <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
                <button type="submit">Réinitialiser</button>
            </form>
        <?php elseif ($step == 4): ?>
            <a href="login.php">Retour à la connexion</a>
        <?php endif; ?>

        
    </div>
</div>