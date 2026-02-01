<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=manif', 'root', '', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));

$formSubmitted = false;

if(isset($_POST['envoi'])){
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : "";
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : "";
    $mail = isset($_POST['mail']) ? trim($_POST['mail']) : "";
    $telephone = isset($_POST['telephone']) ? trim($_POST['telephone']) : "";
    $mdp = isset($_POST['mdp']) ? trim($_POST['mdp']) : "";

    $nomError = $prenomError = $mailError = $telephoneError = $mdpError = "";

    if(empty($nom) || empty($prenom) || empty($mail) || empty($telephone) || empty($mdp)){
        $nomError = "Veuillez compléter tous les champs.";
    } elseif(strlen($nom) < 2 || strlen($prenom) < 2){
        $nomError = "Le nom et le prénom doivent avoir au moins 2 caractères.";
    } elseif(!preg_match("/^\d{10}$/", $telephone)){
        $telephoneError = "Le numéro de téléphone doit contenir exactement 10 chiffres.";
    } elseif(!is_numeric($telephone)){
        $telephoneError = "Le numéro de téléphone ne doit contenir que des chiffres.";
    } elseif(!filter_var($mail, FILTER_VALIDATE_EMAIL)){
        $mailError = "L'adresse email n'est pas valide.";
    } elseif(strlen($mdp) < 8 || !preg_match("/\d/", $mdp)){
        $mdpError = "Le mot de passe doit contenir au moins 8 caractères avec au moins un chiffre.";
    } else {
        $nom = htmlspecialchars($nom);
        $prenom = htmlspecialchars($prenom);
        $mail = htmlspecialchars($mail);
        $telephone = intval($telephone); 
        $mdp = sha1($mdp);

        $inserUser = $bdd->prepare('INSERT INTO participant(nom, prenom, mail, telephone, mdp) VALUES(?, ?, ?, ?, ?)');
        $inserUser->execute(array($nom, $prenom, $mail, $telephone, $mdp));

        $recupPart = $bdd->prepare('SELECT id FROM participant WHERE nom = ? AND prenom = ?');
        $recupPart->execute(array($nom, $prenom));

        if($recupPart->rowCount() > 0){
            $result = $recupPart->fetch();
            $_SESSION['id'] = $result['id'];
            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['mail'] = $mail;
            $_SESSION['telephone'] = $telephone;
            $_SESSION['mdp'] = $mdp;
            $formSubmitted = true; 
            $roleId = 1; 
            $userId = $result['id']; 
        }
    }
}

if ($formSubmitted) {
    unset($_SESSION['nomValue']);
    unset($_SESSION['prenomValue']);
    unset($_SESSION['mailValue']);
    unset($_SESSION['telephoneValue']);
    unset($_SESSION['mdpValue']);

    header("Location: connexion.php");
    exit; 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Manifestation</title>
    <link rel="stylesheet" href="../../style/style_membre/inscription.css">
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
    <div class="signup-container">
        <div class="signup-card">
            
            <!-- En-tête -->
            <div class="signup-header">
                <div class="user-badge">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <line x1="20" y1="8" x2="20" y2="14"/>
                        <line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                    Nouveau membre
                </div>
                <h1>Créez votre compte</h1>
                <p>Rejoignez notre communauté en quelques secondes</p>
            </div>

            <!-- Formulaire -->
            <form method="post" class="signup-form">
                
                <div class="input-row">
                    <!-- Champ Nom -->
                    <div class="input-group half <?php echo !empty($nomError) ? 'error' : ''; ?>">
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
                                placeholder="Votre nom"
                                autocomplete="family-name"
                                value="<?php echo isset($_SESSION['nomValue']) ? $_SESSION['nomValue'] : ''; ?>"
                            >
                        </div>
                        <?php if (!empty($nomError)): ?>
                            <span class="error-message">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                <?php echo $nomError; ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Champ Prénom -->
                    <div class="input-group half <?php echo !empty($prenomError) ? 'error' : ''; ?>">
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
                                placeholder="Votre prénom"
                                autocomplete="given-name"
                                value="<?php echo isset($_SESSION['prenomValue']) ? $_SESSION['prenomValue'] : ''; ?>"
                            >
                        </div>
                        <?php if (!empty($prenomError)): ?>
                            <span class="error-message">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                <?php echo $prenomError; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Champ Email -->
                <div class="input-group <?php echo !empty($mailError) ? 'error' : ''; ?>">
                    <label for="mail">Adresse email</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <input 
                            type="email" 
                            id="mail" 
                            name="mail" 
                            placeholder="exemple@email.com"
                            autocomplete="email"
                            value="<?php echo isset($_SESSION['mailValue']) ? $_SESSION['mailValue'] : ''; ?>"
                        >
                    </div>
                    <?php if (!empty($mailError)): ?>
                        <span class="error-message">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <?php echo $mailError; ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Champ Téléphone -->
                <div class="input-group <?php echo !empty($telephoneError) ? 'error' : ''; ?>">
                    <label for="telephone">Téléphone</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <input 
                            type="tel" 
                            id="telephone" 
                            name="telephone" 
                            placeholder="06 12 34 56 78"
                            autocomplete="tel"
                            value="<?php echo isset($_SESSION['telephoneValue']) ? $_SESSION['telephoneValue'] : ''; ?>"
                        >
                    </div>
                    <?php if (!empty($telephoneError)): ?>
                        <span class="error-message">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <?php echo $telephoneError; ?>
                        </span>
                    <?php else: ?>
                        <span class="input-hint">10 chiffres sans espaces</span>
                    <?php endif; ?>
                </div>

                <!-- Champ Mot de passe -->
                <div class="input-group <?php echo !empty($mdpError) ? 'error' : ''; ?>">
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
                            placeholder="Choisissez un mot de passe"
                            autocomplete="new-password"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <?php if (!empty($mdpError)): ?>
                        <span class="error-message">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <?php echo $mdpError; ?>
                        </span>
                    <?php else: ?>
                        <span class="input-hint">8 caractères minimum avec au moins 1 chiffre</span>
                    <?php endif; ?>
                </div>

                <!-- Bouton d'inscription -->
                <button type="submit" name="envoi" class="submit-button">
                    <span>S'inscrire</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>

            </form>

            <!-- Footer -->
            <div class="signup-footer">
                <p>Vous avez déjà un compte ? <a href="connexion.php">Connectez-vous !</a></p>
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
            document.querySelector('.signup-card').classList.add('loaded');
        });

        // Animation des shapes
        const shapes = document.querySelectorAll('.shape');
        shapes.forEach((shape, index) => {
            shape.style.animationDelay = `${index * 0.5}s`;
        });
    </script>

</body>
</html>