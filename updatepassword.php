<?php
// update-password.php
include('PDO.php');

$plain_password = "jenny237";
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

try {
    $stmt = $connexion->prepare("UPDATE utilisateur SET password = ? WHERE username = 'admin'");
    $stmt->bind_param("s", $hashed_password);
    
    if ($stmt->execute()) {
        echo "Password updated successfully!";
        echo "<br>New hash: " . $hashed_password;
    } else {
        echo "Update failed";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// SECURITY NOTE: DELETE THIS FILE AFTER USE!
?>