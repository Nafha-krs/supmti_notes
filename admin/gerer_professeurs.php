<?php
session_start();
require_once('../includes/config.php');
if ($_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit(); }

$stmt = $conn->query("SELECT * FROM utilisateur WHERE role = 'professeur'");
$profs = $stmt->fetchAll();
?>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'suppression_reussie'): ?>
    <div class="alert-success">
        ✅ Professeur supprimé avec succès.
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Professeurs</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="sidebar">
        <h3>☰ MENU</h3>
        <a href="gerer_etudiants.php">🎓 G. Étudiants</a>
        <a href="gerer_professeurs.php">👨‍🏫 G. Professeurs</a>
        <a href="../logout.php">🔒 Se déconnecter</a>
    </div>

    <div class="content">
        <h2>➕ Ajouter Professeur</h2>
        <a class="btn" href="ajouter_professeur.php">➕ Ajouter</a>

        <table>
            <tr>
                <th>ID</th><th>Nom</th><th>Email</th><th>Action</th>
            </tr>
            <?php foreach ($profs as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nom'] ?></td>
                <td><?= $p['email'] ?></td>
                <td>
                    <a href="modifier_professeur.php?id=<?= $p['id'] ?>">✏️</a>
                    <a href="supprimer_utilisateur.php?id=<?= $p['id'] ?>" onclick="return confirm('Supprimer ?')">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
