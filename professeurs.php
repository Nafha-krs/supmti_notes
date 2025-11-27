<?php
session_start(); 
require_once('includes/config.php');

$successMessage = "";
if (isset($_GET['message'])) {
    if ($_GET['message'] == 'modifie') {
        $successMessage = "Modification réussie ✅";
    } elseif ($_GET['message'] == 'ajout') {
        $successMessage = "Professeur ajouté avec succès.";
    } elseif ($_GET['message'] == 'supprime') {
        $successMessage = "Professeur supprimé avec succès. ";
    } elseif ($_GET['message'] == 'erreur') {
        $successMessage = "Erreur lors de l'opération. Veuillez réessayer.";
    } elseif ($_GET['message'] == 'email_existe') {
        $successMessage = "cet email existe déjà.";
    }

}


$sql = "SELECT u.id, u.nom, u.prenom, u.email, p.specialite, p.module, p.type, p.tel 
        FROM professeur p
        JOIN utilisateur u ON p.id_utilisateur = u.id";
$stmt = $pdo->query($sql);
$professeurs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Professeurs</title>
  <link rel="stylesheet" href="professeurss.css"> 
</head>
<body>
  <div class="container">
    
    <div class="sidebar">
      <h2>☰ MENU</h2>
      <a href="etudiants.php">G.Etudiants</a>
      <a href="professeurs.php">G.Professeurs</a>
      <div class="logout">
    <form action="logout.php" method="post">
    <button type="submit">Se déconnecter</button>
  </form>
</div>

    </div>
    
    <div class="main-content">

<?php if (!empty($successMessage)) : ?>
  <?php
    $errorTypes = ['erreur', 'email_existe'];
    $isError = isset($_GET['message']) && in_array($_GET['message'], $errorTypes);
    $messageClass = $isError ? 'error-message' : 'success-message';
  ?>
  <div class="<?= $messageClass ?>"><?= htmlspecialchars($successMessage) ?></div>
<?php endif; ?>

      <div class="top-bar">
        <button id="btn-ajouter" class="add-btn">+ Ajouter Professeur</button>
        <div class="search-box">
          <input type="text" id="searchInput" placeholder="🔍 Rechercher...">
        </div>
      </div>

      <div id="form-ajout" style="display: none; margin-bottom: 20px;">
        <form id="form-ajout-prof" class="form-style" method="post" action="ajouter_professeur.php">
          <h3>Ajouter un Professeur</h3>
          <input type="text" name="nom" placeholder="Nom" required>
          <input type="text" name="prenom" placeholder="Prénom" required>
          <input type="email" name="email" placeholder="E-mail" required>
          <input type="text" name="specialite" placeholder="Spécialité" required>
          <input type="text" name="module" placeholder="Module" required>
          <select name="type" required>
            <option value="" disabled selected>-- Type --</option>
            <option value="Permanent">Permanent</option>
            <option value="Vacataire">Vacataire</option>
          </select>
          <input type="text" name="tel" placeholder="N° Téléphone" required>
          <button type="submit" class="submit-btn">Enregistrer</button>
        </form>
      </div>

      <table>
        <thead>
          <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>E-mail</th>
            <th>Spécialité</th>
            <th>Module</th>
            <th>Type</th>
            <th>N° Tel</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($professeurs as $prof): ?>
            <tr>
              <td><?= htmlspecialchars($prof['nom']) ?></td>
              <td><?= htmlspecialchars($prof['prenom']) ?></td>
              <td><?= htmlspecialchars($prof['email']) ?></td>
              <td><?= htmlspecialchars($prof['specialite']) ?></td>
              <td><?= htmlspecialchars($prof['module']) ?></td>
              <td><?= htmlspecialchars($prof['type']) ?></td>
              <td><?= htmlspecialchars($prof['tel']) ?></td>
              <td>
                <a href="modifier_professeur.php?id=<?= $prof['id'] ?>" title="Modifier">📝</a>

                 &nbsp;
                    <a href="supprimer_professeur.php?id=<?= $prof['id'] ?>" title="Supprimer" onclick="return confirm('Voulez-vous vraiment supprimer ce professeur ?');">🗑️</a>
                </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  </div>


  <script>
    document.getElementById('btn-ajouter').addEventListener('click', function () {
      const form = document.getElementById('form-ajout');
      form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
    });

    document.getElementById('searchInput').addEventListener('keyup', function () {
      const searchValue = this.value.toLowerCase();
      const rows = document.querySelectorAll('table tbody tr');

      rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
      });
    });

  </script>
  <script>
  function activerEdition(row, id) {
    document.querySelectorAll('tr.edition-active').forEach(r => {
      r.classList.remove('edition-active');
      r.querySelectorAll('td').forEach(td => td.contentEditable = false);
      const existingForm = r.querySelector('.save-form');
      if (existingForm) existingForm.remove();
    });

    row.classList.add('edition-active');
    row.style.border = '2px solid black';

    const cells = row.querySelectorAll('td');
    for (let i = 0; i < cells.length - 1; i++) {
      cells[i].contentEditable = true;
    }

    const actionsCell = cells[cells.length - 1];
    const saveForm = document.createElement('form');
    saveForm.method = 'POST';
    saveForm.action = 'modifier_professeur.php';
    saveForm.classList.add('save-form');

    const fields = ['nom', 'prenom', 'email', 'specialite', 'module', 'type', 'tel'];
    fields.forEach((field, i) => {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = field;
      input.value = cells[i].innerText.trim();
      input.dataset.cellIndex = i;
      saveForm.appendChild(input);
    });

    const inputId = document.createElement('input');
    inputId.type = 'hidden';
    inputId.name = 'id_utilisateur';
    inputId.value = id;
    saveForm.appendChild(inputId);

    const saveBtn = document.createElement('button');
    saveBtn.type = 'submit';
    saveBtn.textContent = 'Enregistrer';
    saveBtn.style.marginLeft = '5px';
    saveForm.appendChild(saveBtn);

    actionsCell.appendChild(saveForm);

    row.addEventListener('input', () => {
      fields.forEach((field, i) => {
        const input = saveForm.querySelector(`input[name="${field}"]`);
        input.value = cells[i].innerText.trim();
      });
    });
  }

  document.querySelectorAll('a[title="Modifier"]').forEach((btn, index) => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const row = this.closest('tr');
      const urlParams = new URLSearchParams(this.href.split('?')[1]);
const id = urlParams.get('id');

      activerEdition(row, id);
    });
  });
</script>

  <script>
  setTimeout(function () {
    const msg = document.querySelector('.success-message');
    if (msg) {
      msg.style.display = 'none';
    }
  }, 3000);
</script>
  <script>
  setTimeout(function () {
    const msg = document.querySelector('.error-message');
    if (msg) {
      msg.style.display = 'none';
    }
  }, 3000);
</script>
</body>
</html>


