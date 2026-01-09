<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="/PROJET_PHP/STYLE/CSS/style.css">
</head>
<body>
<div class="container">
    <h2>Inscription</h2>

        <form action="traitement.php" method="POST">

        <label>Nom</label><br>
        <input type="text" name="nom"><br><br>

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Téléphone</label><br>
        <input type="text" name="telephone"><br><br>

        <label>Mot de passe</label><br>
        <input type="password" name="password"><br><br>

      <button type="submit">S'inscrire</button>

      <p class="link"> Déjà un compte ?
        <a href="login.php">Se connecter</a>
      </p>
</div>


</form>



</body>
</html>
