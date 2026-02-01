<?php
$bdd = new PDO('mysql:host=localhost;dbname=manif;', 'root', '');

// Définir des valeurs par défaut
$titre = '';
$description = '';
$date = '';
$heure = '';
$responsable = '';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $getid = $_GET['id'];

    $recupAct = $bdd->prepare('SELECT * FROM activite WHERE id = ?');
    $recupAct->execute(array($getid));

    if ($recupAct->rowCount() > 0) {
        $activiteInfo = $recupAct->fetch();
        $titre = $activiteInfo['titre'];
        $description = str_replace('<br />', '', $activiteInfo['description']);
        $date = $activiteInfo['date'];
        $heure = $activiteInfo['heure'];
        $responsable = $activiteInfo['responsable'];

        $recupResponsables = $bdd->query('SELECT nom FROM responsable');
        $responsables = $recupResponsables->fetchAll(PDO::FETCH_COLUMN);
        $recupResponsables->closeCursor();

        if (isset($_POST['valider'])) {
            $titre_saisi = htmlspecialchars($_POST['titre']);
            $description_saisi = nl2br(htmlspecialchars($_POST['description']));
            $nouvelle_date = date('Y-m-d', strtotime($_POST['date']));
            $nouvelle_heure = $_POST['heure'];
            $nouveau_responsable = $_POST['responsable'];

            $updateAct = $bdd->prepare('UPDATE activite SET titre = ?, description = ?, date = ?, heure = ?, responsable = ? WHERE id = ?');
            $updateAct->execute(array($titre_saisi, $description_saisi, $nouvelle_date, $nouvelle_heure, $nouveau_responsable, $getid));
            header('Location: ../activite/activite.php');
        }
    } else {
        echo "Aucune activité trouvée";
        exit;
    }
} else {
    header('Location: ../activite/activite.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATALYS — Modifier l'activité</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style/style_admin/modifier_act.css">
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
            <a href="../activite/activite.php" class="active">Afficher</a>
            <a href="publier_act.php">Publier</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">
            Membres
            <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-menu">
            <a href="../membre.php">Participant</a>
            <a href="gerer_participant.php">Participation</a>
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
          <span class="gradient-text">Modifier l'activité</span>
        </h1>
        <p class="form-subtitle">Mettez à jour les informations de votre manifestation</p>
      </div>

      <form action="" method="post" class="activity-form">
        <div class="form-grid">
          <div class="form-group full-width">
            <label for="titre" class="form-label">
              Titre de l'activité
            </label>
            <input type="text" id="titre" name="titre" class="form-input" value="<?= htmlspecialchars($titre) ?>" required>
          </div>

          <div class="form-group full-width">
            <label for="description" class="form-label">
              Description
            </label>
            <textarea id="description" name="description" rows="5" class="form-input form-textarea" required><?= htmlspecialchars($description) ?></textarea>
          </div>

          <div class="form-group full-width">
            <label for="responsable" class="form-label">
              Responsable
            </label>
            <select id="responsable" name="responsable" class="form-input form-select" required>
              <?php foreach ($responsables as $r): ?>
                <option value="<?= htmlspecialchars($r) ?>" <?= ($r == $responsable) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($r) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="date" class="form-label">
              Date
            </label>
            <input type="date" id="date" name="date" class="form-input" value="<?= $date ?>" required>
          </div>

          <div class="form-group">
            <label for="heure" class="form-label">
              Heure
            </label>
            <input type="time" id="heure" name="heure" class="form-input" value="<?= $heure ?>" required>
          </div>
        </div>

        <div class="form-actions">
          <a href="../activite/activite.php" class="btn-ghost">← Annuler</a>
          <button type="submit" name="valider" class="btn-primary">
            ✓ Enregistrer les modifications
          </button>
        </div>
      </form>

      <!-- Delete Section -->
      <div class="danger-zone">
        <div class="danger-zone-header">
        </div>
        <a href="supprimer_act.php?id=<?= $getid ?>" class="btn-delete-full" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette activité ?');">
          Supprimer l'activité
        </a>
      </div>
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

</body>
</html>