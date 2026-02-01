<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=manif', 'root', '');
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

if (!isset($_SESSION['mdp'])) {
    header('Location: ../espace_admin/connexion/connexion.php');
    exit;
}

$message = '';
$messageType = '';
$responsables = array();

$requeteResponsables = $bdd->query('SELECT id, nom FROM responsable');
while ($responsable = $requeteResponsables->fetch()) {
    $responsables[$responsable['id']] = $responsable['nom'];
}

if (isset($_POST['envoie'])) {
    if (!empty($_POST['titre']) && !empty($_POST['description']) && !empty($_POST['date'])) {
        $titre = htmlspecialchars($_POST['titre']);
        $description = nl2br(htmlspecialchars($_POST['description']));
        $date = date('Y-m-d', strtotime($_POST['date']));
        $heure = !empty($_POST['heure']) ? $_POST['heure'] : null;
        $responsableId = $_POST['responsable'];

        $inserAct = $bdd->prepare('INSERT INTO activite(titre, description, date, heure, responsable, id_responsable) VALUES(:titre, :description, :date, :heure, :responsableName, :responsableId)');
        $inserAct->execute(array(':titre' => $titre, ':description' => $description, ':date' => $date, ':heure' => $heure, ':responsableName' => $responsables[$responsableId], ':responsableId' => $responsableId));

        $message = 'L\'activité a été créée avec succès !';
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
    <title>FATALYS — Publier une activité</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style/style_admin/publier_act.css">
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
            <a href="publier_act.php" class="active">Publier</a>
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
            <a href="../../espace_admin/update/ajouter_resp.php">Ajouter</a>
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
          <span class="gradient-text">Créer une activité</span>
        </h1>
        <p class="form-subtitle">Remplissez les informations de votre manifestation</p>
      </div>

      <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?>" id="alert">
          <span class="alert-icon"><?= $messageType === 'success' ? '✓' : '⚠' ?></span>
          <span><?= $message ?></span>
        </div>
      <?php endif; ?>

      <form action="#" method="post" class="activity-form">
        <div class="form-grid">
          <div class="form-group full-width">
            <label for="titre" class="form-label">
              Titre de l'activité
            </label>
            <input type="text" id="titre" name="titre" class="form-input" placeholder="Ex: Concert de jazz" required>
          </div>

          <div class="form-group full-width">
            <label for="description" class="form-label">
              Description
            </label>
            <textarea id="description" name="description" rows="5" class="form-input form-textarea" placeholder="Décrivez votre activité..." required></textarea>
          </div>

          <div class="form-group full-width">
            <label for="responsable" class="form-label">
              Responsable
            </label>
            <select id="responsable" name="responsable" class="form-input form-select" required>
              <option value="">Sélectionner un responsable</option>
              <?php foreach ($responsables as $id => $responsable): ?>
                <option value="<?= $id ?>"><?= htmlspecialchars($responsable) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="date" class="form-label">
              Date
            </label>
            <input type="date" id="date" name="date" class="form-input" required>
          </div>

          <div class="form-group">
            <label for="heure" class="form-label">
              Heure
            </label>
            <input type="time" id="heure" name="heure" class="form-input" required>
          </div>
        </div>

        <div class="form-actions">
          <a href="../activite/activite.php" class="btn-ghost">← Retour</a>
          <button type="submit" name="envoie" class="btn-primary">
            ✓ Publier l'activité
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