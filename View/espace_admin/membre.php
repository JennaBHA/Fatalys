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
    $deleteUser = $bdd->prepare('DELETE FROM participant WHERE id = ?');
    if ($deleteUser->execute([$id])) {
        $message = 'Membre supprimé avec succès';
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
    <title>FATALYS — Gestion des membres</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/style_admin/afficher_membre.css">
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
            <a href="membre.php" class="active">Participant</a>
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

<!-- Header Section -->
<section class="page-header">
  <div class="container">
    <div class="header-content">
      <h1 class="page-title">
        <span class="gradient-text">Membres</span>
      </h1>
      <p class="page-subtitle">Gérez tous les participants inscrits</p>
    </div>
  </div>
</section>

<!-- Members Section -->
<section class="members-section">
  <div class="container">
    <?php if ($message): ?>
      <div class="alert alert-<?= $messageType ?>" id="alert">
        <span class="alert-icon"><?= $messageType === 'success' ? '✓' : '⚠' ?></span>
        <span><?= $message ?></span>
      </div>
    <?php endif; ?>

    <div class="members-stats">
      <?php
      $totalMembers = $bdd->query('SELECT COUNT(*) FROM participant')->fetchColumn();
      ?>
      <div class="stat-badge">
        <span class="stat-number"><?= $totalMembers ?></span>
        <span class="stat-label">Membres inscrits</span>
      </div>
    </div>

    <div class="members-grid">
      <?php
      $recupUsers = $bdd->query('SELECT id, prenom, nom, mail, telephone, mdp, role FROM participant ORDER BY prenom, nom');
      while ($user = $recupUsers->fetch()) {
      ?>
        <div class="member-card">
          <div class="member-header">
            <div class="member-avatar">
              <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
            </div>
            <div class="member-title">
              <h3><?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?></h3>
              <span class="member-role"><?= htmlspecialchars($user['role']) ?></span>
            </div>
          </div>

          <div class="member-details">
            <div class="detail-row">
              <span class="detail-text"><?= htmlspecialchars($user['mail']) ?></span>
            </div>
            <div class="detail-row">
              <span class="detail-text"><?= htmlspecialchars($user['telephone']) ?></span>
            </div>
            <div class="detail-row">
              <span class="detail-text password-masked">••••••••</span>
            </div>
          </div>

          <div class="member-actions">
            <!-- <a href="../espace_admin/connexion/modifier_membre.php?id=<?= $user['id'] ?>" class="btn-edit">
              ✏️ Modifier
            </a> -->
            <form method="post" style="flex: 1;" onsubmit="return confirm('Êtes-vous sûr de vouloir bannir <?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?> ?');">
              <button type="submit" name="id" value="<?= $user['id'] ?>" class="btn-delete">
                Bannir
              </button>
            </form>
          </div>
        </div>
      <?php
      }
      $recupUsers->closeCursor();
      ?>
    </div>

    <?php if ($totalMembers == 0): ?>
      <div class="empty-state">
        <div class="empty-icon">👥</div>
        <h3>Aucun membre</h3>
        <p>Il n'y a pas encore de participants inscrits</p>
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