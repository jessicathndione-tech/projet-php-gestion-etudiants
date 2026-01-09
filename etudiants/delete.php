<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id'])) {
    echo "Accès interdit";
    exit;
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM etudiants WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur lors de la suppression";
    }
}
