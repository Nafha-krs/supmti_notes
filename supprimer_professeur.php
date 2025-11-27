<?php
require_once('includes/config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt1 = $pdo->prepare("DELETE FROM professeur WHERE id_utilisateur = ?");
        $stmt1->execute([$id]);

        $stmt2 = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
        $stmt2->execute([$id]);

        header("Location: professeurs.php?message=supprime");
        exit();
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
    }
}
?>
