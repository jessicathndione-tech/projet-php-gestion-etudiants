<?php
session_start();
require_once "../config.php";

// Sécurité
if (!isset($_SESSION['user_id'])) {
    echo "Accès interdit";
    exit;
}

if (!isset($_GET['id'])) {
    echo "Étudiant introuvable";
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Récupérer l'étudiant
$sql = "SELECT * FROM etudiants WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$etudiant = $result->fetch_assoc();

if (!$etudiant) {
    echo "Étudiant introuvable";
    exit;
}

// TRAITEMENT MODIFICATION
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

        $sql = "UPDATE etudiants
                SET nom=?, prenom=?, telephone=?, departement=?, filiere=?
                WHERE id=? AND user_id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssii",
            $nom,
            $prenom,
            $telephone,
            $departement,
            $filiere,
            $id,
            $user_id
        );

        if ($stmt->execute()) {
        header("Location: index.php?edit=success");
    exit;
}

 else {
            echo "<p style='color:red;'>Erreur de modification</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="../STYLE/CSS/style.css">
</head>
<body>
<div>
    <h2>Modifier étudiant</h2>

    <form method="POST">

        <label>Nom</label><br>
        <input type="text" name="nom"
           value="<?= htmlspecialchars($etudiant['nom']) ?>" required><br><br>

        <label>Prénom</label><br>
        <input type="text" name="prenom"
           value="<?= htmlspecialchars($etudiant['prenom']) ?>" required><br><br>

        <label>Téléphone</label><br>
        <input type="text" name="telephone"
           value="<?= htmlspecialchars($etudiant['telephone']) ?>" required><br><br>

        <label>Département</label><br>
        <input type="text" name="departement"
           value="<?= htmlspecialchars($etudiant['departement']) ?>" required><br><br>

        <label>Filière</label><br>
        <input type="text" name="filiere"
           value="<?= htmlspecialchars($etudiant['filiere']) ?>" required><br><br>

        <button type="submit">Modifier</button>
         <a href="index.php" class="btn-return">← Retour à la liste</a>
</form>

<br>


</body>
</html>
