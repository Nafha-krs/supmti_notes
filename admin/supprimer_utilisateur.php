<?php
$host = 'localhost';
$dbname = 'gestion_notes';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];

    if ($type === 'etudiant') {
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: gerer_etudiants.php?msg=suppression_reussie");
        exit();
    } elseif ($type === 'professeur') {
        $stmt = $pdo->prepare("DELETE FROM professeurs WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: gerer_professeurs.php?msg=suppression_reussie");
        exit();
    } else {
        echo "Type d'utilisateur invalide.";
    }
} else {
    echo "Paramètres manquants.";
}
?>
