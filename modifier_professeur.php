<?php
require_once ('includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_utilisateur = $_POST['id_utilisateur'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $module = trim($_POST['module'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $tel = trim($_POST['tel'] ?? '');

    if (
        !empty($id_utilisateur) && !empty($nom) && !empty($prenom) && !empty($email) &&
        !empty($specialite) && !empty($module) && !empty($type) && !empty($tel)
    ) {
        try {
            $stmt1 = $pdo->prepare("UPDATE utilisateur SET nom = ?, prenom = ?, email = ? WHERE id = ?");
            $stmt1->execute([$nom, $prenom, $email, $id_utilisateur]);

            $stmt2 = $pdo->prepare("UPDATE professeur SET nom = ?, prenom = ?, email = ?, specialite = ?, module = ?, type = ?, tel = ? WHERE id_utilisateur = ?");
            $stmt2->execute([$nom, $prenom, $email, $specialite, $module, $type, $tel, $id_utilisateur]);

            header("Location: professeurs.php?message=modifie");
            exit();
        } catch (PDOException $e) {
            error_log("Erreur SQL : " . $e->getMessage());
            header("Location: professeurs.php?message=erreur");
            exit();
        }
    } else {
        echo "Erreur : ID utilisateur manquant ou champs incomplets.";
    }
} else {
    echo "Méthode non autorisée.";
}
 