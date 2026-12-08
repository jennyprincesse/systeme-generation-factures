<?php
include('PDO.php');
$dates = date('Y-m-d');
include('sidebar.php');
?>

<!DOCTYPE html>
<html>
<head>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta charset="UTF-8">
    <title>Formulaire</title>
    <style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
    }

    /* Form Container */
    .form-container {
        background-color: skyblue; /* Changed to blue background */
        padding: 2rem;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 20px auto;
    }

    /* Header */
    .header1 {
        text-align: center;
        margin-bottom: 2rem;
    }

    .header1 h3 {
        color: red; /* Changed to red color */
        font-size: 1.8rem;
        text-transform: uppercase;
        margin: 0;
        padding: 1rem 0;
    }

    /* Rest of the CSS remains the same */
    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        font-weight: bold;
        margin: 0.5rem 0;
        text-align: left;
    }

    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 0.8rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
    }

    button {
        background-color: #4CAF50;
        color: white;
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #45a049;
    }

    .designation_suggestions,
    #client_suggestions {
        position: absolute;
        background: white;
        border: 1px solid #ddd;
        max-height: 150px;
        overflow-y: auto;
        z-index: 1000;
        width: 100%;
        top: 100%;
        left: 0;
        display: none;
    }

    .designation_suggestions li,
    #client_suggestions li {
        padding: 0.8rem;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .designation_suggestions li:hover,
    #client_suggestions li:hover {
        background-color: #f8f8f8;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
    }

    th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    #nouveau-client {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 5px;
        margin: 1.5rem 0;
        border: 1px solid #eee;
    }

    .add-product-button {
        margin: 1.5rem 0;
    }

    .suggestions-container {
        position: relative;
    }
</style>
</head>
<body>
    
    <div class="form-container">
        <div class="header1">
            <h3>Welcome here</h3>
        </div>
        <form id="formulaire" action="basededonnée.php" method="post">
       <!-- Remove duplicate client section and fix IDs -->
       <div class="form-group">
   
    <div class="suggestions-container">
    <label for="nom_client">Nom_Client:</label> 
        <input type="text" name="nom_client" id="nom_client" 
               class="client-input" placeholder="Rechercher un client" autocomplete="off">
        <ul id="client_suggestions" class="designation_suggestions"></ul>
    </div>
    <label for="contact_client">Contact_Client:</label>
    <input type="number" name="contact_client" id="contact_client" 
           placeholder="Contact">
</div>

   



            <div class="form-group">
                <label for="OBJET">OBJET :</label>
                <input type="text" name="OBJET" id="OBJET" placeholder="">
            </div>
 

            <div class="form-group">
                <label for="num_products">Nombre de produits:</label>
                <input type="number" name="num_products" id="num_products" min="1" placeholder="">
            </div>

            <div class="add-product-button">
                <button type="button" onclick="addProductRows()">Ajouter les produits</button>
            </div>

            <table id="product_table">
    <thead>
        <tr>
            <th>Désignation</th>
            <th>PU</th>
            <th>Quantité</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
<!-- Change this in your HTML -->
<td>
    <div class="suggestions-container">
        <input type="text" name="désignation[]" class="designation-input" 
               placeholder="Rechercher une désignation">
        <ul class="designation_suggestions"></ul>
    </div>
</td>
            <td><input type="number" name="PU[]" placeholder="PU"></td>
            <td><input type="number" name="Quantité[]" placeholder="Quantité"></td>
            <td><button type="button" onclick="deleteRow(this)">Supprimer</button></td>
        </tr>
    </tbody>
</table>
            <div class="form-actions">
                <button type="submit">Enregistrer</button>
            </div>
            
            </div>
            </div>
            
            </div>
        </form>
    </div><script>
// Client Search Functionality
document.addEventListener('input', function(e) {
    if (e.target && e.target.matches('.client-input')) {
        const input = e.target;
        const query = input.value.trim();
        const suggestionsList = document.getElementById('client_suggestions');

        if (query.length > 1) {
            fetch(`search_clients.php?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    suggestionsList.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(client => {
                            const li = document.createElement('li');
                            // Modify the client suggestion display
li.textContent = client.contact ? 
    `${client.nom} (${client.contact})` : 
    client.nom;
                            li.style.padding = '5px';
                            li.style.cursor = 'pointer';
                            li.addEventListener('click', () => {
                                input.value = client.nom;
                                document.getElementById('contact_client').value = client.contact;
                                suggestionsList.style.display = 'none';
                            });
                            suggestionsList.appendChild(li);
                        });
                        suggestionsList.style.display = 'block';
                    } else {
                        suggestionsList.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
        } else {
            suggestionsList.style.display = 'none';
        }
    }
});


// Dynamic Product Rows Management
// Modified Dynamic Product Rows Management
function addProductRows() {
    const num_products = parseInt(document.getElementById('num_products').value);
    const tbody = document.querySelector('#product_table tbody');

    // Clear existing rows only if we have a valid number
    if (num_products > 0) {
        tbody.innerHTML = '';

        // Add new rows with proper suggestion lists
        for (let i = 0; i < num_products; i++) {
            const row = tbody.insertRow();
            row.innerHTML = `
                <td>
                    <div class="suggestions-container">
                        <input type="text" name="désignation[]" class="designation-input" 
                               placeholder="Rechercher une désignation">
                        <ul class="designation_suggestions" style="display: none;"></ul>
                    </div>
                </td>
                <td><input type="number" name="PU[]" placeholder="PU"></td>
                <td><input type="number" name="Quantité[]" placeholder="Quantité"></td>
                <td><button type="button" onclick="deleteRow(this)">Supprimer</button></td>
            `;
        }
    } else {
        tbody.innerHTML = ''; // Clear if number is 0 or invalid
    }
}

// Event Delegation for Designation Inputs
document.addEventListener('input', function(e) {
    if (e.target && e.target.matches('.designation-input')) {
        const input = e.target;
        const query = input.value.trim();
        const suggestionsList = input.nextElementSibling;

        if (query.length > 2) {
            fetch(`search_designation.php?query=${encodeURIComponent(query)}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    suggestionsList.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item;
                            li.style.padding = '5px';
                            li.style.cursor = 'pointer';
                            li.addEventListener('click', () => {
                                input.value = item;
                                suggestionsList.style.display = 'none';
                            });
                            suggestionsList.appendChild(li);
                        });
                        suggestionsList.style.display = 'block';
                    } else {
                        suggestionsList.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    suggestionsList.style.display = 'none';
                });
        } else {
            suggestionsList.style.display = 'none';
        }
    }
});

// Separate click listener outside the input handler
document.addEventListener('click', function(e) {
    if (!e.target.matches('.designation-input')) {
        document.querySelectorAll('.designation_suggestions').forEach(list => {
            list.style.display = 'none';
        });
    }
});
// Delete Row Function
function deleteRow(btn) {
    const row = btn.closest('tr');
    row.remove();
}</script>
</body>
</html>