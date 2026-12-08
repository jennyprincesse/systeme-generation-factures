<?php
include('PDO.php');

if (isset($_GET['id'])) {
    $facture_id = intval($_GET['id']);
    $stmt = $connexion->prepare("SELECT * FROM facture WHERE id = ?");
    $stmt->execute([$facture_id]);
    $facture = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$facture) {
        die("Facture non trouvée.");
    }
} else {
    die("ID de facture non fourni.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression de la Facture</title>
    <style>
        /* Add your CSS styles here */
    </style>
</head>
<body onload="window.print();">

<div class="facture">
    <h1>Facture #<?php echo $facture['id']; ?></h1>
    <div><strong>Client:</strong> <?php echo $facture['client_name']; ?></div>
    <div><strong>Date:</strong> <?php echo $facture['date']; ?></div>
    <div><strong>Montant:</strong> <?php echo $facture['amount']; ?> FCFA</div>
</div>

</body>
</html>