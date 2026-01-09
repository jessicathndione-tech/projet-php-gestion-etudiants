<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="STYLE/CSS/style.css">

</head>
<body>



<div class="container">
    <h2>Connexion</h2>
        <form action="login_traitement.php" method="POST">
            <label> Email</label>
            <input type="email" name="email" require>

            <label> MOT de passe</label>
            <input type="password" name="password" require>

            <button type="submit"> se connecter </button>

             <a href="register.php">Créer un compte</a>
        </form>


</div>

</body>
</html>
