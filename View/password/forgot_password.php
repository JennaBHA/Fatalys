<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Site web</title>
  </head>
  <body>
    <h2>Forgot password</h2>
    <form method="post">
      <div class="container">
        <label for="email"><b>Email</b></label>
        <input type="email" placeholder="Enter Email" name="email" required>
        <button type="submit">Send me a random password</button>
      </div>
    </form>
  </body>
</html>

<?php
if(isset($_POST['email']))
{
    $password = uniqid();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    // echo $password;

    $message = "Bonjour, voici votre nouveau mot de passe : $password";
    $headers = 'Content-type: text/plain; charset="utg-8"'." ";

    if(mail($_POST['email'], 'Mot de passe oublié', $message, $headers))
    {
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$hashedPassword, $_POST['email']]);
        echo "Mail envoyé";
    }
    else 
    {
        echo "Une erreur est survenu";
    }
}

?>