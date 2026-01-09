<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id'])) {
    echo "Accès interdit";
    exit;
}
$user_id=$_SESSION['user_id'];

// TRAITEMENT DU FORMULAIRE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !empty($_POST['nom']) &&
        !empty($_POST['prenom']) &&
        !empty($_POST['telephone']) &&
        !empty($_POST['departement']) &&
        !empty($_POST['filiere'])
    ) {

        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $departement = htmlspecialchars($_POST['departement']);
        $filiere = htmlspecialchars($_POST['filiere']);
        $user_id = $_SESSION['user_id'];

        $sql = "INSERT INTO etudiants
                (nom, prenom, telephone, departement, filiere, user_id)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $nom,
            $prenom,
            $telephone,
            $departement,
            $filiere,
            $user_id
        );

        if ($stmt->execute()) {
            header("Location: index.php?add=success");
        exit;
}
 else {
            echo "<p style='color:red;'>Erreur : " . $stmt->error . "</p>";
        }

        $stmt->close();
        $conn->close();
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter étudiant</title>
    <link rel="stylesheet" href="../STYLE/CSS/style.css">
</head>
<body>

<div class="container-large">
<h2>Ajouter un étudiant</h2>

<form action="add.php" method="POST">

    <label>Nom</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Prénom</label><br>
    <input type="text" name="prenom" required><br><br>

    <label>Téléphone</label><br>
    <input type="text" name="telephone" required><br><br>

    <label>Département</label><br>
    <input type="text" name="departement" required><br><br>

    <label>Filière</label><br>
    <input type="text" name="filiere" required><br><br>

    <button type="submit">Ajouter</button>
</form>

<br>
<a href="../dashboard.php">Retour au dashboard</a>
</div>
</body>
</html>
