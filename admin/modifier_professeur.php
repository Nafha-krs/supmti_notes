<?php
include '../connexion.php';

if (!isset($_GET['id'])) {
    echo "ID manquant.";
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM utilisateurs WHERE id = ? AND role = 'professeur'";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$professeur = $stmt->fetch();

if (!$professeur) {
    echo "Professeur introuvable.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];

    $sql_update = "UPDATE utilisateurs SET nom = ?, email = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->execute([$nom, $email, $id]);

    header("Location: gerer_professeurs.php");
    exit;
}
?>

<h2>Modifier Professeur</h2>
<form method="POST">
    Nom : <input type="text" name="nom" value="<?= htmlspecialchars($professeur['nom']) ?>"><br>
    Email : <input type="email" name="email" value="<?= htmlspecialchars($professeur['email']) ?>"><br>
    <button type="submit">Mettre à jour</button>
</form>
