<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Accès interdit";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="STYLE/CSS/style.css">
</head>
<body>

<div class="container">

        <h2>Bienvenue <?= htmlspecialchars($_SESSION['user_nom']) ?> 👋</h2>

    <p style="text-align:center; margin-bottom:20px;">
        Que souhaitez-vous faire aujourd’hui ?
    </p>

    <a href="etudiants/index.php">
        <button>🎓 Gérer les étudiants</button>
    </a>

    <a href="logout.php">
        <button style="background:#e53e3e; margin-top:10px;">
            🚪 Se déconnecter
        </button>
    </a>
    




</div>

</body>
</html>
