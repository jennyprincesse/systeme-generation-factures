<?php
session_start(); // Must be the first line
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) { // Syntax fixed here
    header("Location: login.php");
    exit();
}





// session_start();
// if (!isset($_SESSION['user'])) {
//   header("Location: login.php"); // Redirect to login page if not logged in
//   exit();
// }
include('PDO.php'); 
// Start the session
error_reporting(E_ALL);
ini_set('display_errors', 1);

$factures = [];

// Check if a search ID is provided
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Facturation - Système de Facturation</title>
  <style>
     :root {
      --primary-color: #007bff;
      --text-color: #333;
      --bg-color: #f5f5f5;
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
    header {
      background-color: var(--primary-color);
      color: white;
      width: 220px; /* Sidebar width */
      height: 100vh; /* Full height */
      position: fixed; /* Fix the sidebar */
      padding: 1rem;
      display: flex;
      flex-direction: column;
      align-items: center; /* Center align items */
    }
    .logo {
      margin-bottom: 20px; /* Space below the logo */
      padding: 10px; /* Padding around the logo */
      border-radius: 8px; /* Rounded corners */
      background-color: white; /* Background color for contrast */
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Subtle shadow */
      overflow: hidden; /* Ensure content doesn't overflow */
    }
    .logo img {
      width: 150px; /* Professional width */
      height: auto; /* Maintain aspect ratio */
      display: block; /* Ensure no bottom space */
    }
    nav ul {
      list-style-type: none;
      padding: 0;
      width: 100%; /* Full width for links */
    }
    nav li a {
      color: #fff;
      padding: 15px 20px; /* Increased padding for larger clickable area */
      display: block;
      text-decoration: none;
      margin-bottom: 10px; /* Space between links */
      border-radius: 4px; /* Rounded corners */
    }
    nav li a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }
    .search-container {
      margin: 20px 0; /* Space around the search bar */
      width: 100%; /* Full width for search */
    }
    .search-container input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 4px;
      outline: none;
    }
    main {
      margin-left: 240px; /* Space for the sidebar */
      padding: 2rem;
      flex-grow: 1;
      background-color: white;
      min-height: 100vh; /* Ensure main content covers full height */
    }
    footer {
      background-color: var(--primary-color);
      color: #fff;
      padding: 1rem;
      text-align: center;
      margin-top: auto;
    }
    </style>
    <body>
    <header>
    <div class="logo">
      <img src="ntee.JPG" alt="Logo"> <!-- Adjust path as necessary -->
    </div>
    <div class="search-container">
        <form method="GET" action="">
            <input type="number" name="id" placeholder="Rechercher par référence de facture" required>
        </form>
    </div>

    <nav>
      <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="invoices.php">Factures</a></li>
        <li><a href="products.php">Produits</a></li>
        <li><a href="reports.php">Rapports</a></li>
        <li><a href="settings.php">Paramètres</a></li>
        <li><a href="disconnect.php">Déconnexion</a></li>
      </ul>
    </nav>
  </header>
  <main>
</body>
</html>