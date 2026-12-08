<?php
include('basededonnée.php');
include('sidebar.php');

// Handle deletions
if (isset($_GET['delete'])) {
    if ($_GET['delete'] === 'all') {
        $connexion->query("DELETE FROM produit");
    } else {
        $id = intval($_GET['delete']);
        $stmt = $connexion->prepare("DELETE FROM produit WHERE ID_FACTURE = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    exit(); // Just exit for AJAX calls
}

// Fetch unique products
$sql = "SELECT ID_FACTURE, designation 
        FROM produit 
        GROUP BY designation 
        ORDER BY designation";

$stmt = $connexion->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
    </head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 2.2em;
            text-align: center;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        /* Button Styles */
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .delete-all-btn {
            background-color: #ff4444;
            color: white;
            padding: 10px 20px;
            margin-bottom: 20px;
            float: right;
        }

        .delete-all-btn:hover {
            background-color: #cc0000;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            table {
                font-size: 0.9em;
            }
            
            .btn {
                padding: 6px 12px;
                font-size: 0.8em;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            color: #6c757d;
            padding: 20px;
            font-style: italic;
        } /* Keep your existing styles */
    </style>

<body>
    <div class="container">
        <h1>Liste des Produits</h1>
        
        <button class="btn delete-all-btn" 
           onclick="confirmDeleteAll()">
            Supprimer Tout
        </button>

        <table id="productsTable">
            <tr>
                <th>Désignation</th>
                <th>Action</th>
            </tr>
            <?php 
            if ($stmt->num_rows > 0) {
                while ($produit = $stmt->fetch_assoc()) : ?>
                    <tr id="product-<?= $produit['ID_FACTURE'] ?>">
                        <td><?= htmlspecialchars($produit['designation']) ?></td>
                        <td>
                            <button class="btn delete-btn" 
                                    onclick="confirmDelete(<?= $produit['ID_FACTURE'] ?>)">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                <?php endwhile;
            } else {
                echo '<tr><td colspan="2">Aucun produit trouvé</td></tr>';
            }
            ?>
        </table>
    </div>

    <script>
    function confirmDelete(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce produit?')) {
            deleteProduct(id);
        }
    }

    function confirmDeleteAll() {
        if (confirm('Êtes-vous sûr de vouloir supprimer tous les produits?')) {
            deleteAllProducts();
        }
    }

    function deleteProduct(id) {
        fetch(`products.php?delete=${id}`)
            .then(response => {
                if (response.ok) {
                    const row = document.getElementById(`product-${id}`);
                    if (row) row.remove();
                } else {
                    alert('Erreur lors de la suppression');
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function deleteAllProducts() {
        fetch('products.php?delete=all')
            .then(response => {
                if (response.ok) {
                    const table = document.getElementById('productsTable');
                    const rowCount = table.rows.length;
                    for (let i = rowCount - 1; i > 0; i--) {
                        table.deleteRow(i);
                    }
                } else {
                    alert('Erreur lors de la suppression totale');
                }
            })
            .catch(error => console.error('Error:', error));
    }
    </script>
</body>
</html>