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
    <title>FATALYS — Gérer les participations</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style/style_admin/gerer_part.css">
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
          <a href="#" class="dropdown-trigger">Activité<span class="dropdown-arrow">▾</span></a>
          <div class="dropdown-menu">
            <a href="../activite/activite.php">Afficher</a>
            <a href="publier_act.php">Publier</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">Membres<span class="dropdown-arrow">▾</span></a>
          <div class="dropdown-menu">
            <a href="../membre.php">Participant</a>
            <a href="gerer_participant.php" class="active">Participation</a>
          </div>
        </div>

        <div class="dropdown">
          <a href="#" class="dropdown-trigger">Responsable<span class="dropdown-arrow">▾</span></a>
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

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <h1 class="page-title"><span class="gradient-text">Participations</span></h1>
    <p class="page-subtitle">Consultez les inscriptions par activité</p>
  </div>
</section>

<!-- Content Section -->
<section class="content-section">
  <div class="container">
    <div class="select-card">
      <form action="gerer_participant.php" method="post">
        <div class="form-group">
          <label class="form-label">
            Sélectionner une activité
          </label>
          <select name="activite" id="activite" class="form-select" required>
            <option value="">Choisir une activité...</option>
            <?php
            $selectedActivite = isset($_POST['activite']) ? $_POST['activite'] : null;
            $recupAct = $bdd->query('SELECT * FROM activite ORDER BY date DESC');
            while ($activite = $recupAct->fetch()) {
                $selected = ($activite['id'] == $selectedActivite) ? 'selected' : '';
                echo "<option value=\"{$activite['id']}\" $selected>" . htmlspecialchars($activite['titre']) . "</option>";
            }
            ?>
          </select>
        </div>
        <button type="submit" class="btn-primary"> Afficher les participants</button>
      </form>
    </div>

    <?php
    if (isset($_POST['activite'])) {
        $activite_id = $_POST['activite'];

        $recupInfo = $bdd->prepare('SELECT activite.titre, activite.description, activite.responsable, participant.nom, participant.prenom
                            FROM inscription
                            JOIN participant ON inscription.participant_id = participant.id
                            JOIN activite ON inscription.activite_id = activite.id
                            WHERE inscription.activite_id = ?');
        $recupInfo->execute([$activite_id]);

        if ($recupInfo->rowCount() > 0) {
            $info = $recupInfo->fetch();
            ?>
            <div class="result-card">
              <div class="activity-info">
                <h2><?= htmlspecialchars($info['titre']) ?></h2>
                <p class="activity-desc"><?= htmlspecialchars($info['description']) ?></p>
                <p class="activity-resp"><strong>Responsable :</strong> <?= htmlspecialchars($info['responsable']) ?></p>
              </div>

              <div class="participants-section">
                <h3>👥 Participants inscrits</h3>
                <div class="participants-list">
                  <?php
                  $recupInfo->execute([$activite_id]); 
                  while ($info = $recupInfo->fetch()) {
                  ?>
                    <div class="participant-item">
                      <span class="participant-avatar">
                        <?= strtoupper(substr($info['prenom'], 0, 1) . substr($info['nom'], 0, 1)) ?>
                      </span>
                      <span class="participant-name"><?= htmlspecialchars($info['prenom']) ?> <?= htmlspecialchars($info['nom']) ?></span>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
            <?php
        } else {
            ?>
            <div class="empty-state">
              <h3>Aucun participant</h3>
              <p>Personne n'est inscrit à cette activité pour le moment</p>
            </div>
            <?php
        }
    }
    ?>

    <div class="back-button-wrapper">
      <a href="../index.php" class="btn-ghost">← Retour</a>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container-nav">
    <div class="footer-content">© 2024 Fatalys — Tous droits réservés</div>
  </div>
</footer>

</body>
</html>