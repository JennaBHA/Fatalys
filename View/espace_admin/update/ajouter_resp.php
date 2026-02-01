<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=manif;', 'root', '');
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

if (!isset($_SESSION['mdp'])) {
    header('Location: ../espace_admin/connexion/connexion.php');
    exit;
}

$message = '';
$messageType = '';

if (isset($_POST['envoie'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mdp'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

        $inserResp = $bdd->prepare('INSERT INTO responsable(nom, prenom, mdp) VALUES(:nom, :prenom, :mdp)');
        $inserResp->execute(array(':nom' => $nom, ':prenom' => $prenom, ':mdp' => $mdp));

        $message = 'Le responsable a été ajouté avec succès !';
        $messageType = 'success';
    } else {
        $message = 'Veuillez compléter tous les champs obligatoires';
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Ajouter un responsable</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style/style_resp/ajouter_resp.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="container-nav">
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
            <a href="../activite/activite.php">Afficher</a>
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
            <a href="../../espace_admin/update/ajouter_resp.php" class="active">Ajouter</a>
          </div>
        </div>

        <a href="../connexion/deconnexion.php" class="btn-outline">Déconnexion</a>
      </div>
    </div>
  </div>
</nav>

<!-- Form Section -->
<section class="form-section">
  <div class="container">
    <div class="form-wrapper">
      <div class="form-header">
        <h1 class="form-title">
          <span class="gradient-text">Ajouter un responsable</span>
        </h1>
        <p class="form-subtitle">Créez un nouveau compte responsable</p>
      </div>

      <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?>" id="alert">
          <span class="alert-icon"><?= $messageType === 'success' ? '✓' : '⚠' ?></span>
          <span><?= $message ?></span>
        </div>
      <?php endif; ?>

      <form action="#" method="post" class="activity-form">
        <div class="form-grid">
          <div class="form-group">
            <label for="nom" class="form-label">
              Nom
            </label>
            <input type="text" id="nom" name="nom" class="form-input" placeholder="Dupont" required>
          </div>

          <div class="form-group">
            <label for="prenom" class="form-label">
              Prénom
            </label>
            <input type="text" id="prenom" name="prenom" class="form-input" placeholder="Jean" required>
          </div>

          <div class="form-group full-width">
            <label for="mdp" class="form-label">
              Mot de passe
            </label>
            <input type="password" id="mdp" name="mdp" class="form-input" placeholder="Mot de passe sécurisé" required>
            <span class="form-hint">Minimum 8 caractères recommandés</span>
          </div>
        </div>

        <div class="form-actions">
          <a href="../index.php" class="btn-ghost">← Annuler</a>
          <button type="submit" name="envoie" class="btn-primary">
            ✓ Ajouter le responsable
          </button>
        </div>
      </form>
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