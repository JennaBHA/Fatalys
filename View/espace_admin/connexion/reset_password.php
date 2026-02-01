<?php
session_start();
include_once("connexion.php");

if(isset($_GET['token'])){
    $token = $_GET['token'];

    if(isset($_POST['submit'])){
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Vérifiez si les mots de passe correspondent
        if($password === $confirm_password){
            // Récupérez l'ID de l'utilisateur associé au token
            $query = $bdd->prepare("SELECT user_id FROM reset_password_requests WHERE token = ?");
            $query->execute([$token]);
            $result = $query->fetch();

            if($result){
                $user_id = $result['user_id'];

                // Mettez à jour le mot de passe de l'utilisateur
                $hashed_password = sha1($password); // Utilisez le bon algorithme de hachage ici
                $update_query = $bdd->prepare("UPDATE participant SET mdp = ? WHERE id = ?");
                $update_query->execute([$hashed_password, $user_id]);

                // Supprimez l'entrée de la table de demandes de réinitialisation
                $delete_query = $bdd->prepare("DELETE FROM reset_password_requests WHERE token = ?");
                $delete_query->execute([$token]);

                echo "Mot de passe réinitialisé avec succès.";
            } else {
                echo "Token invalide.";
            }
        } else {
            echo "Les mots de passe ne correspondent pas.";
        }
    }
}
?>

<form method="post">
    <input type="password" name="password" placeholder="Nouveau mot de passe" required>
    <input type="password" name="confirm_password" placeholder="Confirmez le mot de passe" required>
    <button type="submit" name="submit">Réinitialiser le mot de passe</button>
</form>
