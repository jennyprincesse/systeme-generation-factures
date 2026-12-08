<?php 
 // Start the session

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}
include('PDO.php'); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

$factures = [];

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $requete = $connexion->query("SELECT * FROM facture WHERE id = $id");

    if ($requete === false) {
        echo "Query Error: " . $connexion->error; 
    } else if ($requete->num_rows > 0) {
        $factures = $requete->fetch_all(MYSQLI_ASSOC);
    } else {
        echo "No invoice found with ID: " . htmlspecialchars($id);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rechercher des Factures</title>
    <meta charset="utf-8">
</head>
<body>
    <form method="GET" action="">
        <input type="number" name="id" placeholder="Rechercher par ID de facture" required>
        <input type="submit" value="Rechercher">
    </form>

    <div id="results">
        <?php if (!empty($factures)): ?>
            <?php foreach ($factures as $facture): ?>
                <p>ID: <?php echo htmlspecialchars($facture['id']); ?>, 
                   Date: <?php echo htmlspecialchars($facture['dates']); ?>, 
                   Client ID: <?php echo htmlspecialchars($facture['ID_CLIENT']); ?>, 
                   Objet: <?php echo htmlspecialchars($facture['OBJET']); ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>