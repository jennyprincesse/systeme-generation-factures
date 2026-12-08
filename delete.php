<?php
include('PDO.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure it is an integer

    // Log the ID being deleted for debugging
    error_log("Attempting to delete invoice with ID: " . $id);

    // Prepare and execute the delete statement
    $stmt = $connexion->prepare("DELETE FROM facture WHERE id = ?");
    
    if (!$stmt) {
        die('Prepare failed: ' . $connexion->error);
    }
    
    $stmt->bind_param('i', $id); // Bind the parameter

    // Execute the statement
    if ($stmt->execute()) {
        // Log successful deletion
        error_log("Successfully deleted invoice with ID: " . $id);
        header("Location: invoices.php?message=Facture supprimée avec succès");
        exit();
    } else {
        error_log("Error deleting invoice: " . $stmt->error);
        echo "Erreur lors de la suppression de la facture.";
    }
} else {
    echo "ID de la facture non spécifié.";
}
?>