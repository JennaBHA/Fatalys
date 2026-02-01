<?php
session_start();
if (!isset($_SESSION['mdp'])) {
    header('Location: connexion.php');
    exit();
}

$bdd = new PDO('mysql:host=localhost;dbname=manif', 'root', '');

$id = $_SESSION['id']; 
$query = $bdd->prepare("SELECT prenom FROM participant WHERE id = :id");
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$result = $query->fetch(PDO::FETCH_ASSOC);
$prenom = $result['prenom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Espace Membre</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/style_membre/index.css">
    <link rel="stylesheet" href="../style/general/navbar.css">
    <link rel="stylesheet" href="../style/general/base.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container">
    <div class="nav-wrapper">
      <a href="index.php" class="logo">
        <span class="logo-icon">✦</span> FATALYS
      </a>
      <div class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="../espace_membre/afficher_part.php">Activités</a>
        <a href="../espace_membre/connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="hero-content">
      <div class="welcome-badge">Bienvenue</div>
      <h1 class="hero-title">
        Bonjour<br>
        <span class="gradient-text"><?= htmlspecialchars($prenom) ?></span>
      </h1>
      <p class="hero-subtitle">
        Explorez les activités disponibles et inscrivez-vous en un clic
      </p>
      <div class="hero-buttons">
        <a href="../espace_membre/afficher_part.php" class="btn-primary">
          Voir les activités
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Quick Stats -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <?php
      // Compter les activités disponibles
      $totalActivites = $bdd->query('SELECT COUNT(*) FROM activite')->fetchColumn();
      
      // Compter les inscriptions de l'utilisateur
      $mesInscriptions = $bdd->prepare('SELECT COUNT(*) FROM inscription WHERE participant_id = ?');
      $mesInscriptions->execute([$id]);
      $totalInscriptions = $mesInscriptions->fetchColumn();
      ?>
      
      <div class="stat-card">
        <div class="stat-number"><?= $totalActivites ?></div>
        <div class="stat-label">Activités disponibles</div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon">✓</div>
        <div class="stat-number"><?= $totalInscriptions ?></div>
        <div class="stat-label">Mes inscriptions</div>
      </div>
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