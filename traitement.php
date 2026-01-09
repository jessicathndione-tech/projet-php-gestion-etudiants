<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !empty($_POST['nom']) &&
        !empty($_POST['email']) &&
        !empty($_POST['telephone']) &&
        !empty($_POST['password'])
    ) {

        // Sécurisation des données
        $nom = htmlspecialchars($_POST['nom'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
        $telephone = htmlspecialchars($_POST['telephone'], ENT_QUOTES, 'UTF-8');
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nom, email, telephone, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nom, $email, $telephone, $password);

        if ($stmt->execute()) {
                header("Location: login.php?success=1");
                    exit;
        } else {
            echo "<p style='color:red;'>Erreur : " . $stmt->error . "</p>";
        }

        $stmt->close();
        $conn->close();

    } else {
        echo "<p style='color:red;'>Tous les champs sont obligatoires</p>";
    }

} else {
    echo "<p style='color:red;'>Accès non autorisé</p>";
}
