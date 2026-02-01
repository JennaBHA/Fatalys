<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=manif;', 'root', '');

if (!$_SESSION['mdp']) {
    header('Location: ../espace_admin/connexion/connexion.php');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Gestion des activités</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style/style_admin/afficher_act.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container">
    <div class="nav-wrapper">
      <a href="../index.php" class="logo">
        <span class="logo-icon">✦</span> FATALYS
      </a>
      <div class="nav-links">
        <a href="../index.php">Accueil</a>
        
        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Activité
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="activite.php" class="active">Afficher</a>
            <a href="../update/publier_act.php">Publier</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Membres
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../membre.php">Participant</a>
            <a href="../update/gerer_participant.php">Participation</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Responsable
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../../espace_resp/responsable.php">Afficher</a>
            <a href="../update/ajouter_resp.php">Ajouter</a>
          </div>
        </div>

        <a href="../connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Header Section -->
<section class="page-header">
  <div class="container">
    <div class="header-content">
      <h1 class="page-title">
        <span class="gradient-text">Activités</span>
      </h1>
      <p class="page-subtitle">Gérez toutes vos manifestations</p>
      <a href="../update/publier_act.php" class="btn-primary">
        + Nouvelle activité
      </a>
    </div>
  </div>
</section>

<!-- Activities Grid -->
<section class="activities-section">
  <div class="container">
    <div class="activities-grid">
      <?php
      $recupAct = $bdd->query('SELECT * FROM activite ORDER BY date DESC');
      while ($activite = $recupAct->fetch()) {
      ?>
        <div class="activity-card">
          <div class="activity-header">
            <h2 class="activity-title"><?= htmlspecialchars($activite['titre']); ?></h2>
          </div>
          
          <p class="activity-description"><?= htmlspecialchars($activite['description']); ?></p>
          
          <div class="activity-details">
            <div class="detail-item">
              <span class="detail-text"><?= htmlspecialchars($activite['date']); ?></span>
            </div>
            <div class="detail-item">
              <span class="detail-text"><?= htmlspecialchars($activite['heure']); ?></span>
            </div>
            <div class="detail-item">
              <span class="detail-text"><?= htmlspecialchars($activite['responsable']); ?></span>
            </div>
          </div>

          <div class="activity-actions">
            <a href="../update/modifier_act.php?id=<?= $activite['id']; ?>" class="btn-edit">
              Modifier
            </a>
            <a href="../update/supprimer_act.php?id=<?= $activite['id']; ?>" class="btn-delete" 
               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?');">
              Supprimer
            </a>
          </div>
        </div>
      <?php
      }
      ?>
    </div>

    <?php if ($recupAct->rowCount() == 0): ?>
      <div class="empty-state">
        <h3>Aucune activité</h3>
        <p>Commencez par créer votre première manifestation</p>
        <a href="../update/publier_act.php" class="btn-primary">Créer une activité</a>
      </div>
    <?php endif; ?>

    <div class="back-button-wrapper">
      <a href="../index.php" class="btn-ghost">← Retour à l'accueil</a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      © 2024 Fatalys — Tous droits réservés
    </div>
  </div>
</footer>

</body>
</html>