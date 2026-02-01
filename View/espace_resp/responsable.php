<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=manif', 'root', '');

if (!isset($_SESSION['mdp'])) {
    header('Location: connexion.php');
    exit;
}

$message = '';
$messageType = '';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $deleteUser = $bdd->prepare('DELETE FROM responsable WHERE id = ?');
    if ($deleteUser->execute([$id])) {
        $message = 'Responsable supprimé avec succès';
        $messageType = 'success';
    } else {
        $message = 'Erreur lors de la suppression';
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Gestion des responsables</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/style_admin/responsable.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container-nav">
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
            <a href="../espace_admin/membre.php">Participant</a>
            <a href="../espace_admin/update/gerer_participant.php">Participation</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Responsable
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../espace_resp/responsable.php" class="active">Afficher</a>
            <a href="../espace_admin/update/ajouter_resp.php">Ajouter</a>
          </div>
        </div>

        <a href="../espace_admin/connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Header Section -->
<section class="page-header">
  <div class="container">
    <div class="header-content">
      <h1 class="page-title">
        <span class="gradient-text">Responsables</span>
      </h1>
      <p class="page-subtitle">Gérez tous les responsables d'activités</p>
      <a href="../espace_admin/update/ajouter_resp.php" class="btn-primary">
        + Nouveau responsable
      </a>
    </div>
  </div>
</section>

<!-- Responsables Section -->
<section class="responsables-section">
  <div class="container">
    <?php if ($message): ?>
      <div class="alert alert-<?= $messageType ?>" id="alert">
        <span class="alert-icon"><?= $messageType === 'success' ? '✓' : '⚠' ?></span>
        <span><?= $message ?></span>
      </div>
    <?php endif; ?>

    <div class="responsables-stats">
      <?php
      $totalResp = $bdd->query('SELECT COUNT(*) FROM responsable')->fetchColumn();
      ?>
      <div class="stat-badge">
        <span class="stat-number"><?= $totalResp ?></span>
        <span class="stat-label">Responsables actifs</span>
      </div>
    </div>

    <div class="responsables-grid">
      <?php
      $recupUsers = $bdd->query('SELECT id, nom, prenom, mdp FROM responsable ORDER BY nom, prenom');
      while ($user = $recupUsers->fetch()) {
      ?>
        <div class="responsable-card">
          <div class="responsable-header">
            <div class="responsable-avatar">
              <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
            </div>
            <div class="responsable-title">
              <h3><?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?></h3>
              <span class="responsable-role">Responsable</span>
            </div>
          </div>

          <div class="responsable-details">
            <div class="detail-row">
              <span class="detail-text password-masked">••••••••</span>
            </div>
          </div>

          <div class="responsable-actions">
            <a href="../espace_admin/update/modifier_resp.php?id=<?= $user['id'] ?>" class="btn-edit">
              Modifier
            </a>
            <form method="post" style="flex: 1;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer <?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?> ?');">
              <button type="submit" name="id" value="<?= $user['id'] ?>" class="btn-delete">
                Supprimer
              </button>
            </form>
          </div>
        </div>
      <?php
      }
      $recupUsers->closeCursor();
      ?>
    </div>

    <?php if ($totalResp == 0): ?>
      <div class="empty-state">
        <h3>Aucun responsable</h3>
        <p>Commencez par ajouter votre premier responsable</p>
        <a href="../espace_admin/update/ajouter_resp.php" class="btn-primary">Ajouter un responsable</a>
      </div>
    <?php endif; ?>

    <div class="back-button-wrapper">
      <a href="../espace_admin/index.php" class="btn-ghost">← Retour à l'accueil</a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container-nav">
    <div class="footer-content">
      © 2024 Fatalys — Tous droits réservés
    </div>
  </div>
</footer>

<script>
// Auto-hide alert after 4 seconds
const alert = document.getElementById('alert');
if (alert) {
  setTimeout(() => {
    alert.style.opacity = '0';
    setTimeout(() => alert.remove(), 300);
  }, 4000);
}
</script>

</body>
</html>