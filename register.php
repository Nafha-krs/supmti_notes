<?php
require_once 'includes/config.php';

$success_message = "";
$error_message = "";

if (isset($_POST['register'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $error_message = "Cet e-mail est déjà utilisé.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $mot_de_passe, $role]);
        $success_message = "Inscription réussie !";
        echo "<meta http-equiv='refresh' content='2;url=index.php'>";
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - SUP MTI NoteOnline</title>
  <link rel="stylesheet" href="register1.css">
</head>
<body>

  <div class="container">
    <img src="images/logo2.jpg" alt="SUP MTI Logo" class="logo">
<?php if ($error_message): ?>
  <div style="color:#d8000c; background:#ffd2d2; border:1px solid #d8000c; padding:12px 0; border-radius:8px; margin-bottom:18px; font-size:18px; font-weight:bold; text-align:center;">
    <?php echo $error_message; ?>
  </div>
<?php endif; ?>
<?php if ($success_message): ?>
  <div style="color:#22bb33; background:#eafaf1; border:1px solid #b6e2c6; padding:12px 0; border-radius:8px; margin-bottom:18px; font-size:18px; font-weight:bold; text-align:center;">
    <?php echo $success_message; ?>
  </div>
<?php endif; ?>

    <form action="#" method="post">
      <label for="nom">Nom :</label>
      <input type="text" id="nom" name="nom" required><br>

        </br>

        <label for="prenom">Prenom :</label>
      <input type="text" id="prenom" name="prenom" required><br>

        </br>
      <label for="email">E-mail :</label>
      <input type="email" id="email" name="email" required><br>

      </br>

      <label for="password">Mot de passe :</label>
      <input type="password" id="password" name="mot_de_passe" required><br>
</br>

      <label for="role">Rôle :</label>
      <select id="role" name="role" required>
        <option value="">-- Sélectionnez un rôle --</option>
        <option value="etudiant">Étudiant</option>
        <option value="professeur">Professeur</option>
      </select><br></br>

      <button type="submit" name="register">S’inscrire</button>
    </form>
  </div>

</body>
</html>
