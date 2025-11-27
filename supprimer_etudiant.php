<?php
require_once('includes/config.php');

if (isset($_GET['id'])) {
    $id_utilisateur = intval($_GET['id']);

    try {
        $stmt1 = $pdo->prepare("DELETE FROM etudiant WHERE id_utilisateur = ?");
        $stmt1->execute([$id_utilisateur]);

        $stmt2 = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
        $stmt2->execute([$id_utilisateur]);

        header("Location: etudiants.php?message=supprime");
        exit();
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
} else {
    echo "ID manquant.";
}
