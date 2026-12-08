<?php
include('PDO.php');
include('sidebar.php');
$requete = $connexion->query("SELECT * FROM facture");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factures</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        .button-container {
            display: flex;
            gap: 10px;
        }
        button {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background-color: #e74c3c; /* Red for delete */
            color: white;
        }
        .imprimer-button {
            background-color: #3498db; /* Blue for print */
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Liste des Factures</h1>
    
    <table>
        <thead>
            <tr>
                <th>Facture</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($contacts = $requete->FETCH_ASSOC()) { ?>
                <tr>
                    <td><a href='table.php?id=<?php echo $contacts['id']; ?>'>Facture <?php echo $contacts['id']; ?></a></td>
                    <td class="button-container">
                        <button onclick="window.location.href='delete.php?id=<?php echo $contacts['id']; ?>'">Supprimer</button>
                        <button class="imprimer-button" onclick="window.location.href='fact.php?id=<?php echo $contacts['id']; ?>'">Imprimer</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>