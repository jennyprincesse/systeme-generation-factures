<?php
session_start();
include('PDO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'reset_password') {
        // Password reset handling
        if (!isset($_SESSION['user'])) {
            die(json_encode(['status' => 'error', 'message' => 'Non autorisé']));
        }

        $currentPassword = $_POST['current-password'];
        $newPassword = $_POST['new-password'];

        // Validate new password
        if (strlen($newPassword) < 8) {
            die(json_encode(['status' => 'error', 'message' => 'Le mot de passe doit contenir au moins 8 caractères']));
        }

        $stmt = $connexion->prepare("SELECT password FROM utilisateur WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (password_verify($currentPassword, $user['password'])) {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateStmt = $connexion->prepare("UPDATE utilisateur SET password = ? WHERE id = ?");
            $updateStmt->bind_param("si", $newHash, $_SESSION['user']);
            $updateStmt->execute();
            echo json_encode(['status' => 'success', 'message' => 'réinitialisé avec succès']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Le mot de passe actuel est incorrect']);
        }
        exit;
    } else {
        // Login handling
        $username = $_POST['username'];
        $password = $_POST['password'];

        $requete = $connexion->prepare("SELECT id, password FROM utilisateur WHERE username = ?");
        $requete->bind_param('s', $username);
        $requete->execute();
        $result = $requete->get_result();

        if ($result->num_rows > 0) {    
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user['id'];
                session_regenerate_id(true);
                header("Location: index.php");
                exit();
            }
        }
        header("Location: login.php?error=true");
        exit();
    }
}