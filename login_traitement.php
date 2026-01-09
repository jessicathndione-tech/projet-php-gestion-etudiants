<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST['email']) && !empty($_POST['password'])) {

        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // ✅ SI EMAIL + MOT DE PASSE SONT CORRECTS
        if ($user && password_verify($password, $user['password'])) {

            // ✅ CRÉATION DE LA SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            // ✅ REDIRECTION
            header("Location: dashboard.php");
            exit;

        } else {
            echo "<p style='color:red;'>Email ou mot de passe incorrect</p>";
            echo "<a href='login.php'>Retour</a>";
        }

        $stmt->close();
        $conn->close();

    } else {
        echo "<p style='color:red;'>Tous les champs sont obligatoires</p>";
        echo "<a href='login.php'>Retour</a>";
    }

} else {
    echo "Accès non autorisé";
}
