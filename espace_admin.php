<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Espace Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <div class="container">
 

     <div class="sidebar">
      <h2>☰ MENU</h2>
      <a href="etudiantss.php">G.Etudiants</a>
      <a href="professeurs.php">G.Professeurs</a>
     <div class="logout">
    <form action="logout.php" method="post">
    <button type="submit">Se déconnecter</button>
  </form>
</div>
    </div>

    <main class="main-content">
      <div class="welcome-box">
        <h2>Bienvenue dans votre espace<br>d’administration</h2>
      </div>
    </main>
  </div>
</body>
</html>