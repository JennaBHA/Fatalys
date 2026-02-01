<?php
session_start();
include_once("connexion.php");

if(isset($_POST['submit'])){
    $email = $_POST['email'];

    // Vérifiez si l'e-mail existe dans la base de données
    $query = $bdd->prepare("SELECT id FROM participant WHERE mail = ?");
    $query->execute([$email]);
    $user = $query->fetch();

    if($user){
        // Générez un token unique
        $token = bin2hex(random_bytes(32));

        // Enregistrez le token dans la base de données
        $query = $bdd->prepare("INSERT INTO reset_password_requests (user_id, token, created_at) VALUES (?, ?, NOW())");
        $query->execute([$user['id'], $token]);

        // Envoyez un e-mail contenant le lien de réinitialisation
        $reset_link = "http://example.com/reset_password.php?token=$token";
        $subject = "Réinitialisation de mot de passe";
        $message = "Pour réinitialiser votre mot de passe, veuillez cliquer sur le lien suivant : $reset_link";
        $headers = "From: benhadj.jenna@gmail.com";

        if(mail($email, $subject, $message, $headers)){
            echo "Un e-mail de réinitialisation a été envoyé à votre adresse e-mail.";
        } else {
            echo "Erreur lors de l'envoi de l'e-mail.";
        }
    } else {
        echo "Adresse e-mail non trouvée dans la base de données.";
    }
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Adresse e-mail" required>
    <button type="submit" name="submit">Envoyer</button>
</form>
