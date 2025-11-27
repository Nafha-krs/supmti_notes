<?php
require_once ('includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_utilisateur = $_POST['id_utilisateur'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $cne = trim($_POST['cne'] ?? '');
    $tel = trim($_POST['tel'] ?? '');

    if (
        !empty($id_utilisateur) && !empty($nom) && !empty($prenom) && !empty($email) &&
        !empty($niveau) && !empty($cne) && !empty($tel)
    ) {
        try {
            $stmt1 = $pdo->prepare("UPDATE utilisateur SET nom = ?, prenom = ?, email = ? WHERE id = ?");
            $stmt1->execute([$nom, $prenom, $email, $id_utilisateur]);

            $stmt2 = $pdo->prepare("UPDATE etudiant SET nom = ?, prenom = ?, email = ?, niveau = ?, cne = ?, tel = ? WHERE id_utilisateur = ?");
            $stmt2->execute([$nom, $prenom, $email, $niveau, $cne, $tel, $id_utilisateur]);

            header("Location: etudiants.php?message=modifie");
            exit();
        } catch (PDOException $e) {
            error_log("Erreur SQL : " . $e->getMessage());
            header("Location: etudiants.php?message=erreur");
            exit();
        }
    } else {
        echo "Erreur : ID utilisateur manquant ou champs incomplets.";
    }
} else {
    echo "Méthode non autorisée.";
}
