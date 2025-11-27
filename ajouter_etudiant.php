<?php
require_once('includes/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $niveau = $_POST['niveau'];
    $cne = $_POST['cne'];
    $tel = $_POST['tel'];

    $mot_de_passe = password_hash('123456', PASSWORD_DEFAULT);
    $role = 'etudiant';

    try {
        $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
        $checkEmail->execute([':email' => $email]);
        $count = $checkEmail->fetchColumn();

        if ($count > 0) {
            header("Location: etudiants.php?message=email_existe");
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

        $sql2 = "INSERT INTO etudiant (id_utilisateur, niveau, cne, tel)
                 VALUES (:id_utilisateur, :niveau, :cne, :tel)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([
            ':id_utilisateur' => $id_utilisateur,
            ':niveau' => $niveau,
            ':cne' => $cne,
            ':tel' => $tel
        ]);

        header("Location: etudiants.php?message=ajout");
        exit();

    } catch (PDOException $e) {
        header("Location: etudiants.php?message=erreur");
        exit();
    }
}
?>
