<?php
include('PDO.php');
include('sidebar.php');

// Initialize sorting session
if (!isset($_SESSION['order_dates'])) {
    $_SESSION['order_dates'] = 'ASC';
}

// Handle delete all request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all'])) {
    $result = $connexion->query("DELETE FROM facture");
    if ($result) {
        $_SESSION['message'] = "Toutes les factures supprimées";
    } else {
        $_SESSION['error'] = "Erreur de suppression: " . mysqli_error($connexion);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Handle sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'dates';
if (isset($_GET['toggle'])) {
    $_SESSION['order_dates'] = ($_SESSION['order_dates'] === 'ASC') ? 'DESC' : 'ASC';
}
$order = $_SESSION['order_dates'];

// Fetch data
$requete = $connexion->query("SELECT * FROM facture ORDER BY dates $order");
if (!$requete) {
    die("Erreur SQL: " . mysqli_error($connexion));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factures</title>
    <style>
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
            cursor: pointer;
        }
        th:hover {
            background-color: #2980b9;
        }
        .button-container {
            display: flex;
            gap: 10px;
        }
        button {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
        }
        .imprimer-button {
            background-color: #3498db;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Liste des Factures</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div style="color:green; padding:10px; margin-bottom:15px;">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="color:red; padding:10px; margin-bottom:15px;">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div>
        <button style="background-color: blue;" onclick="window.location.href='?sort=dates&toggle=true'">
            Trier par Date (<?php echo $_SESSION['order_dates']; ?>)
        </button>
        
        <form method="post" style="display:inline-block">
            <button type="submit" name="delete_all" style="background-color: #e74c3c;">
                Supprimer Tout
            </button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th onclick="window.location.href='?sort=dates&toggle=true'">Facture</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($contacts = $requete->fetch_assoc()) { ?>
                <tr>
                    <td><a href='table.php?id=<?php echo $contacts['id']; ?>'>Facture <?php echo $contacts['id']; ?></a></td>
                    <td class="button-container">
                        <button style="background-color:#3498db" 
                                onclick="window.location.href='delete.php?id=<?php echo $contacts['id']; ?>'">
                            Supprimer
                        </button>
                        <button class="imprimer-button" 
                                onclick="window.location.href='fact.php?id=<?php echo $contacts['id']; ?>'">
                            Imprimer
                        </button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
