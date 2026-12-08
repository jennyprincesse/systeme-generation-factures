<?php
session_start(); // Add this line
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système de facturation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('BG2.PNG');
            background-size: cover;    /* Fills entire screen */
            background-position: center; /* Centers image */
            background-repeat: no-repeat; /* No tiling */
            
        }

        .login-container {
            background-color: skyblue;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 20px;
        }

        button {
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button[type="submit"] {
            background-color: #4CAF50;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }

        /* Reset Password Specific Styles */
        #reset-password-btn {
            background-color: #FF9800;
            margin-top: 20px;
        }

        #reset-password-btn:hover {
            background-color: #F57C00;
        }

        #reset-password-form {
            margin-top: 30px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
        }

        #reset-password-form label {
            color: #333;
            font-weight: bold;
        }

        #save-new-password {
            background-color: #2196F3;
            margin-top: 10px;
        }

        #save-new-password:hover {
            background-color: #1976D2;
        }
       
    </style>
</head>
<body>
  
    <div class="login-container">
        <h1>Connexion</h1>

        <?php if (isset($_GET['logout'])): ?>
            <p class="logout-message">Vous êtes déconnecté avec succès. Veuillez fermer cette fenêtre ou l'onglet.</p>
        <?php endif; ?>

        <form id="login-form" method="POST" action="user.php">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Se connecter</button>
        </form>

        <p class="error-message">
            <?php if (isset($_GET['error'])): ?>
                Nom d'utilisateur ou mot de passe incorrect.
            <?php endif; ?>
        </p>

        
</body>
</html>