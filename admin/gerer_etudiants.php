<?php
session_start();
require_once('../includes/config.php');
if ($_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit(); }

$stmt = $conn->query("SELECT * FROM utilisateur WHERE role = 'etudiant'");
$etudiants = $stmt->fetchAll();
?>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'suppression_reussie'): ?>
    <div class="alert-success">
        ✅ Étudiant supprimé avec succès.
    </div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Étudiants</title>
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
        <h2>➕ Ajouter Étudiant</h2>
        <a class="btn" href="ajouter_etudiant.php">➕ Ajouter</a>
        <a href="supprimer_utilisateur.php?id=<?= $etudiant['id'] ?>&type=etudiant" onclick="return confirm('Confirmer la suppression ?')">🗑️</a>


        <table>
            <tr>
                <th>ID</th><th>Nom</th><th>Email</th><th>Action</th>
            </tr>
            <?php foreach ($etudiants as $e): ?>
            <tr>
                <td><?= $e['id'] ?></td>
                <td><?= $e['nom'] ?></td>
                <td><?= $e['email'] ?></td>
                <td>
                    <a href="modifier_etudiant.php?id=<?= $e['id'] ?>">✏️</a>
                    <a href="supprimer_utilisateur.php?id=<?= $e['id'] ?>" onclick="return confirm('Supprimer ?')">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
