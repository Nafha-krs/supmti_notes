<?php
require_once('includes/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $specialite = $_POST['specialite'];
    $module = $_POST['module'];
    $type = $_POST['type'];
    $tel = $_POST['tel'];

    $mot_de_passe = password_hash('123456', PASSWORD_DEFAULT);
    $role = 'professeur';

    try {
        $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
        $checkEmail->execute([':email' => $email]);
        $count = $checkEmail->fetchColumn();

        if ($count > 0) {
            header("Location: professeurs.php?message=email_existe");
            exit();
        }

        $sql1 = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
                 VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':mot_de_passe' => $mot_de_passe,
            ':role' => $role
        ]);

        $id_utilisateur = $pdo->lastInsertId();

        $sql2 = "INSERT INTO professeur (id_utilisateur, specialite, module, type, tel)
                 VALUES (:id_utilisateur, :specialite, :module, :type, :tel)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([
            ':id_utilisateur' => $id_utilisateur,
            ':specialite' => $specialite,
            ':module' => $module,
            ':type' => $type,
            ':tel' => $tel
        ]);

        header("Location: professeurs.php?message=ajout");
        exit();

    } catch (PDOException $e) {
        header("Location: professeurs.php?message=erreur");
        exit();
    }
}
?>
