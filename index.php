<?php 
include('PDO.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$factures = [];
// Check if a search ID is provided
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    // Redirect to reports.php with the search ID
    header("Location: reports.php?id=$id");
    exit; // Stop further execution
}

// Include the sidebar
include('sidebar.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer une facture - Système de facturation</title>
  <style>
    :root {
      --primary-color: #007bff;
      --secondary-color: #0056b3;
      --text-color: #333;
      --bg-color: #f5f5f5;
      --border-color: #ccc;
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Arial', sans-serif;
      background-color: var(--bg-color);
      display: flex;
      min-height: 100vh;
    }
    main {
      margin-left: 10px; /* Space for the sidebar */
      padding: 2rem;
      flex-grow: 1;
      background-color: white;
      min-height: 100vh; /* Ensure main content covers full height */
    }
    .hero {
      text-align: center;
      padding: 4rem 2rem;
      background-color: #fff;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .hero h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
    }
    .cta-buttons .btn {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      border-radius: 4px;
      transition: background-color 0.3s ease;
      margin: 0 0.5rem;
    }
    .cta-buttons .btn-primary {
      background-color: var(--primary-color);
      color: #fff;
      text-decoration: none;
    }
    .cta-buttons .btn-primary:hover {
      background-color: var(--secondary-color);
    }
    .cta-buttons .btn-secondary {
      background-color: #fff;
      color: var(--primary-color);
      border: 1px solid var(--primary-color);
      text-decoration: none;
    }
    .cta-buttons .btn-secondary:hover {
      background-color: var(--primary-color);
      color: #fff;
    }
    footer {
      background-color: var(--primary-color);
        color: #fff;
        padding: 1rem;
        text-align: center;
        position: fixed;
        bottom: 10px; /* 10px from bottom */
        left: 10px; /* Match sidebar margin */
        width: calc(100% - 10px); /* Account for sidebar space */
        margin: 0;
      
    }
  </style>
</head>
<body>
  <main>
    <section class="hero">
      <h1>Bienvenue sur notre Système de Facturation</h1>
      <p>Créez et gérez facilement vos factures en quelques clics.</p>
      <div class="cta-buttons">
        <a href="formulaire.php" class="btn btn-primary">Créer une facture</a>
        <a href="invoices.php" class="btn btn-secondary">Voir les factures</a>
      </div>
    </section>
    <footer>
      <p>&copy; 2024/2025 Système de Facturation. Tous droits réservés.</p>
    </footer>
  </main>
</body>
</html>