<?php
session_start();
if (!$_SESSION['mdp']) {
    header('Location: ../espace_admin/connexion/connexion.php');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/general/base.css">
    <link rel="stylesheet" href="../style/general/navbar.css">
    <link rel="stylesheet" href="../style/general/bouton.css">
    <link rel="stylesheet" href="../style/general/footer.css">
    <link rel="stylesheet" href="../style/style_admin/index.css">

</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container">
    <div class="nav-wrapper">
      <a href="../espace_admin/index.php" class="logo">
        <span class="logo-icon">✦</span> FATALYS
      </a>
      <div class="nav-links">
        <a href="../espace_admin/index.php">Accueil</a>
        
        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Activité
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../espace_admin/activite/activite.php">Afficher</a>
            <a href="../espace_admin/update/publier_act.php">Publier</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Membres
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="membre.php">Participant</a>
            <a href="../espace_admin/update/gerer_participant.php">Participation</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Responsable
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../espace_resp/responsable.php">Afficher</a>
            <a href="../espace_admin/update/ajouter_resp.php">Ajouter</a>
          </div>
        </div>

        <a href="../espace_admin/connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="hero-content">
      <div class="badge">Admin Dashboard</div>
      <h1 class="hero-title">
        Bienvenue sur<br>
        <span class="gradient-text">FATALYS</span>
      </h1>
      <p class="hero-subtitle">
        Gérez vos manifestations, vos membres et vos responsables en toute simplicité.
      </p>
      <div class="hero-buttons">
        <a href="../espace_admin/activite/activite.php" class="btn-primary">
          Gérer les activités
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Quick Actions -->
<section class="quick-actions">
  <div class="container">
    <h2 class="section-title">Actions rapides</h2>
    <div class="actions-grid">
      <a href="../espace_admin/activite/activite.php" class="action-card">
        <h3>Activités</h3>
      </a>
      <a href="../espace_admin/update/publier_act.php" class="action-card">
        <h3>Publier</h3>
      </a>
      <a href="membre.php" class="action-card">
        <h3>Membres</h3>
      </a>
      <a href="../espace_resp/responsable.php" class="action-card">
        <h3>Responsables</h3>
      </a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      © 2024 Fatalys — Espace Administrateur
    </div>
  </div>
</footer>

</body>
</html>