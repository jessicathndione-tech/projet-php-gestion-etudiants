<?php
session_start();
session_destroy();
header("Location: login.php");
exit;


echo "<br><a href='login.php'>Connexion</a>";
?>