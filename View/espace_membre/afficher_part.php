<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=manif;', 'root', '');
if (!isset($_SESSION['mdp'])) {
    header('Location: ../connexion/connexion.php');
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Activités disponibles</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/general/navbar.css">
    <link rel="stylesheet" href="../style/general/base.css">
    <link rel="stylesheet" href="../style/style_membre/afficher_part.css">

</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container-nav">
    <div class="nav-wrapper">
      <a href="index.php" class="logo">
        <span class="logo-icon">✦</span> FATALYS
      </a>
      <div class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="afficher_part.php" class="active">Activités</a>
        <a href="../espace_membre/connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Header -->
<section class="page-header">
  <div class="container">
    <h1 class="page-title"><span class="gradient-text">Activités</span></h1>
    <p class="page-subtitle">Découvrez et inscrivez-vous aux événements</p>
  </div>
</section>

<!-- Activities -->
<section class="activities-section">
  <div class="container">
    <div class="activities-grid">
      <?php
      $recupAct = $bdd->query('SELECT * FROM activite ORDER BY date DESC');
      while ($activite = $recupAct->fetch()) {
          $isInscrit = false;
          if (isset($_SESSION['id'])) {
              $participant_id = $_SESSION['id'];
              $checkInscription = $bdd->prepare('SELECT * FROM inscription WHERE participant_id = ? AND activite_id = ?');
              $checkInscription->execute([$participant_id, $activite['id']]);
              $isInscrit = ($checkInscription->rowCount() > 0);
          }
      ?>
        <div class="activity-card <?= $isInscrit ? 'inscrit' : '' ?>">
          <?php if ($isInscrit): ?>
            <div class="inscrit-badge">✓ Inscrit</div>
          <?php endif; ?>
          
          <div class="activity-header">
            <h2><?= htmlspecialchars($activite['titre']) ?></h2>
          </div>
          
          <p class="activity-desc"><?= htmlspecialchars($activite['description']) ?></p>
          
          <div class="activity-details">
            <div class="detail-item">
              <span><?= htmlspecialchars($activite['date']) ?></span>
            </div>
            <div class="detail-item">
              <span><?= htmlspecialchars($activite['heure']) ?></span>
            </div>
            <div class="detail-item">
              <span><?= htmlspecialchars($activite['responsable']) ?></span>
            </div>
            <div class="detail-item">
              <span><?= htmlspecialchars($activite['participants']) ?> participants</span>
            </div>
          </div>

          <div class="activity-actions">
            <?php if ($isInscrit): ?>
              <a href="../espace_membre/desinscription.php?id=<?= $activite['id'] ?>" class="btn-unsubscribe">
                🗑️ Se désinscrire
              </a>
            <?php else: ?>
              <a href="../espace_membre/participation.php?id=<?= $activite['id'] ?>" class="btn-subscribe">
                ✓ Participer
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container-nav">
    <div class="footer-content">© 2024 Fatalys — Tous droits réservés</div>
  </div>
</footer>

</body>
</html>