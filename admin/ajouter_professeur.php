<?php
$conn = new mysqli("localhost", "root", "", "nom_de_ta_base"); 

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $role = "professeur";
    $mot_de_passe = password_hash("123456", PASSWORD_DEFAULT); 

    if (!empty($nom) && !empty($email)) {
        
        $check = $conn->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "⚠️ Cet email est déjà utilisé.";
        } else {
            $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nom, $email, $mot_de_passe, $role);
            if ($stmt->execute()) {
                $message = "✅ Professeur ajouté avec succès !";
            } else {
                $message = "❌ Erreur lors de l'ajout.";
            }
        }
    } else {
        $message = "⚠️ Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Professeur</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h2>Ajouter un professeur</h2>

        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form action="" method="POST">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" required>

            <label for="email">Email :</label>
            <input type="email" name="email" id="email" required>

            <button type="submit">Ajouter</button>
        </form>

        <br>
        <a href="gerer_professeurs.php" class="back-link">← Retour</a>
    </div>
</body>
</html>
