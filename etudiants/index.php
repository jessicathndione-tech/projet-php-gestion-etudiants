<?php
session_start();


require_once "../config.php";


if (!isset($_SESSION['user_id'])) {
    echo "Accès interdit";
    exit;
}

$user_id = $_SESSION['user_id'];
$search = "";

if (isset($_GET['search'])) {
    $search = htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8');

    
    $sql = "SELECT * FROM etudiants
            WHERE user_id = ?
            AND (nom LIKE ? OR prenom LIKE ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $search, $search);
} else {
    $sql = "SELECT * FROM etudiants WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
    <link rel="stylesheet" href="../STYLE/CSS/style.css">
</head>
<body>
<div class="container-large">
    <h2>Mes étudiants</h2>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="🔍 Rechercher un étudiant" value="<?= $search ?>">
        <button type="submit" class="search-button">Rechercher</button>
    </form>


    <a href="add.php" class="btn-add">Ajouter un étudiant</a>


    <table class="styled-table">
        <tr>
         <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Département</th>
            <th>Filière</th>
            <th>Action</th>
         </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td><?= htmlspecialchars($row['telephone']) ?></td>
            <td><?= htmlspecialchars($row['departement']) ?></td>
            <td><?= htmlspecialchars($row['filiere']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Modifier</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
                 onclick="return confirm('Supprimer ?')">Supprimer</a>

            </td>

        </tr>
    <?php } ?>

</table>


    <a href="../dashboard.php">Retour</a>
</div>
</body>
</html>
