<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=manif', 'root', '', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
$nom_error = $mdp_error = ""; 

if(isset($_POST['envoi'])){
    if(!empty($_POST['nom']) AND !empty($_POST['prenom']) AND !empty($_POST['mdp'])){
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $mdp = $_POST['mdp'];

        $recupPart = $bdd->prepare('SELECT id, nom, prenom, mdp FROM responsable WHERE nom = ? AND prenom = ?'); 
        $recupPart->execute(array($nom, $prenom));

        if($recupPart->rowCount() > 0){
            $donnees = $recupPart->fetch();
            if (password_verify($mdp, $donnees['mdp'])) { 
                $_SESSION['nom'] = $nom;
                $_SESSION['prenom'] = $prenom;
                $_SESSION['mdp'] = $mdp;
                $_SESSION['id'] = $donnees['id'];
                header('Location: ../index.php');
            } else {
                $mdp_error = "Mot de passe incorrect";
            }
        } else {
            $nom_error = "Nom et prénom incorrects";
        }
    } else {
        $mdp_error = "Veuillez compléter tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Responsable — Manifestation</title>
    <link rel="stylesheet" href="../../style/style_resp/connexion.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    
    <!-- Arrière-plan animé -->
    <div class="background">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Bouton retour -->
    <a href="../../espace_admin/accueil.php" class="back-button">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Retour
    </a>

    <!-- Container principal -->
    <div class="login-container">
        <div class="login-card">
            
            <!-- En-tête -->
            <div class="login-header">
                <div class="resp-badge">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Espace Responsable
                </div>
                <h1>Connexion</h1>
                <p>Accédez à votre espace de gestion</p>
            </div>

            <!-- Formulaire -->
            <form method="post" class="login-form">
                
                <!-- Champ Nom -->
                <div class="input-group <?php echo !empty($nom_error) ? 'error' : ''; ?>">
                    <label for="nom">Nom</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input 
                            type="text" 
                            id="nom" 
                            name="nom" 
                            placeholder="Entrez votre nom"
                            autocomplete="family-name"
                            value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>"
                        >
                    </div>
                </div>

                <!-- Champ Prénom -->
                <div class="input-group">
                    <label for="prenom">Prénom</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input 
                            type="text" 
                            id="prenom" 
                            name="prenom" 
                            placeholder="Entrez votre prénom"
                            autocomplete="given-name"
                            value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>"
                        >
                    </div>
                    <?php if (!empty($nom_error)): ?>
                        <span class="error-message">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <?php echo $nom_error; ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Champ Mot de passe -->
                <div class="input-group <?php echo !empty($mdp_error) ? 'error' : ''; ?>">
                    <label for="mdp">Mot de passe</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input 
                            type="password" 
                            id="mdp" 
                            name="mdp" 
                            placeholder="Entrez votre mot de passe"
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <?php if (!empty($mdp_error)): ?>
                        <span class="error-message">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <?php echo $mdp_error; ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Bouton de connexion -->
                <button type="submit" name="envoi" class="submit-button">
                    <span>Se connecter</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>

            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p>Vous gérez des événements pour votre organisation</p>
            </div>

        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('mdp');
            const eyeIcon = document.querySelector('.eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }

        // Animation au chargement
        window.addEventListener('load', () => {
            document.querySelector('.login-card').classList.add('loaded');
        });

        // Animation des shapes
        const shapes = document.querySelectorAll('.shape');
        shapes.forEach((shape, index) => {
            shape.style.animationDelay = `${index * 0.5}s`;
        });
    </script>

</body>
</html>