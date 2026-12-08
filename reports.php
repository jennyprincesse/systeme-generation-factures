<?php
include('PDO.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$factures = [];
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$specific_date = isset($_GET['specific_date']) ? $_GET['specific_date'] : date('Y-m-d');
$search_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Construction de la requête
$sql = "SELECT f.id, f.dates, f.OBJET, c.nom AS client_nom, SUM(p.PU * p.Quantité) AS total 
        FROM facture f
        LEFT JOIN client c ON f.ID_CLIENT = c.id
        LEFT JOIN produit p ON f.id = p.ID_FACTURE
        WHERE 1=1";

if ($search_id) {
    $sql .= " AND f.id = $search_id";
} elseif (!empty($report_type)) {
    switch ($report_type) {
        case 'day':
            $sql .= " AND DATE(f.dates) = '$specific_date'";
            break;
        case 'week':
            $sql .= " AND YEARWEEK(f.dates, 1) = YEARWEEK('$specific_date', 1)";
            break;
        case 'month':
            $sql .= " AND MONTH(f.dates) = MONTH('$specific_date') AND YEAR(f.dates) = YEAR('$specific_date')";
            break;
        case 'year':
            $sql .= " AND YEAR(f.dates) = YEAR('$specific_date')";
            break;
    }
}

$sql .= " GROUP BY f.id ORDER BY f.dates DESC";
$result = $connexion->query($sql);

if ($result) {
    $factures = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - Système de Facturation</title>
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
            width: 220px;
            height: 100vh;
            position: fixed;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .logo {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .logo img {
            width: 150px;
            height: auto;
            display: block;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
            width: 100%;
        }
        nav li a {
            color: #fff;
            padding: 15px 20px;
            display: block;
            text-decoration: none;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        nav li a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .search-container {
            margin: 20px 0;
            width: 100%;
        }
        .search-container input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            outline: none;
        }
        main {
            margin-left: 240px;
            padding: 2rem;
            flex-grow: 1;
            background-color: white;
            min-height: 100vh;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        .report-controls {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .report-controls select, .report-controls input {
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .total-box {
            background: #e9ecef;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
            color: #333;
        }
        button {
            padding: 8px 16px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
<header>
    <div class="logo">
        <img src="ntee.JPG" alt="Logo">
    </div>
    <div class="search-container">
        <form method="GET" action="">
            <input type="number" name="id" placeholder="Rechercher par référence" value="<?= $search_id ?>">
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
<div class="container">
    <h1>Rapports des Factures</h1>
    
    <div class="report-controls">
        <form method="GET">
            <input type="hidden" name="id" value="<?= $search_id ?>">
            <select name="report_type" required>
                <option value="">Choisir un rapport</option>
                <option value="day" <?= $report_type == 'day' ? 'selected' : '' ?>>Journalier</option>
                <option value="week" <?= $report_type == 'week' ? 'selected' : '' ?>>Hebdomadaire</option>
                <option value="month" <?= $report_type == 'month' ? 'selected' : '' ?>>Mensuel</option>
                <option value="year" <?= $report_type == 'year' ? 'selected' : '' ?>>Annuel</option>
            </select>
            
            <input type="date" name="specific_date" value="<?= $specific_date ?>" 
                   <?= $report_type == 'year' ? 'style="display:none;"' : '' ?>>
            
            <button type="submit">Générer</button>
        </form>
    </div>

    <?php if (!empty($factures)): ?>
        <div class="total-box">
            Total Général: <?= number_format(array_sum(array_column($factures, 'total')), 2) ?> FCFA
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Réf</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Objet</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($factures as $facture): ?>
                    <tr>
                        <td><?= htmlspecialchars($facture['id']) ?></td>
                        <td><?= date('d/m/Y', strtotime($facture['dates'])) ?></td>
                        <td><?= htmlspecialchars($facture['client_nom'] ?? 'Non renseigné') ?></td>
                        <td><?= htmlspecialchars($facture['OBJET']) ?></td>
                        <td><?= number_format($facture['total'], 2) ?> FCFA</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune facture trouvée pour cette période.</p>
    <?php endif; ?>
</div>
</main>

<script>
    document.querySelector('[name="report_type"]').addEventListener('change', function() {
        const dateInput = document.querySelector('[name="specific_date"]');
        dateInput.style.display = this.value === 'year' ? 'none' : 'inline-block';
    });
</script>
</body>
</html>