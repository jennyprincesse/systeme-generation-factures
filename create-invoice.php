<?php  include('PDO.php');
include('sidebar.php');
$dates = date('Y-m-d');
  ?>
 <!DOCTYPE html>
<html>
    <head>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
        <meta charset="UFT-8">
        <title>formulaire</title>
    </head>
   <style>
    .form-wrapper{
        background-color: #f5f5f5;
        max-width: 600px;
        color: black;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid blue;
        border-radius: 70px;
        text-align: center;
        margin-top: 80px;

    }
    .header1{
        text-align: center;
        text-transform: uppercase;
color: blue;
    }
    .form-wrapper label{
        display: block;
        margin-bottom:5px;
        font-weight: bold;
    }
    .form-wrapper
        input[type ="text"],
        .form-wrapper
    input[type="date"],
    .form-wrapper
    input[type="number"],
    .form-wrapper select{
width:100%;
padding: 8x;
border: 1px solid #ccc;
border-radius: 4px;
box-sizing: border-box;
margin-bottom: 15px;
    }
    .form-actions{
        text-align: right;
    }
    .form-actions button{
        background-color: #4CAF50;
        color:white;
        padding:10px 20px;
        border:none;
        border-radius: 4px;
        cursor:pointer;
        font-size: 16px;
    }
    .form-actions button:hover{
        background-color: #45a049;
    }
    #nouveau-client{
        background-color: #f5f5f5;
padding: 20px;
border: 1px solid #ddd;
border-radius: 5px;
margin: 20px;

    }
    #nouveau-client h3{
        margin-top: 0;
    }
    table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                padding: 8px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
   </style>
   <body>
   <div class="header1">
    welcome here
    
   </div>
   <form  action="basededonnée.php" method="post">
    <!-- <div class="form-wrapper">
   <label for ="date">dates :</label>
  <br>
        </div> -->


        <div class="form-wrapper">
    <label for="ID_CLIENT">CLIENT:</label>
    <select name="ID_CLIENT" id="ID_CLIENT">
        <option value="">Choisir un client</option>
        <?php
        // Récupération de la liste des clients
        $stmt = $connexion->query("SELECT id, nom FROM client");
        //while ($client = $stmt->fetch(PDO::FETCH_ASSOC)) {
            while ($client = $stmt->FETCH_ASSOC()) {
            echo "<option value='" . $client['id'] . "'>" . $client['nom'] . "</option>";
        }
        ?>
    </select>
</div>


 
   <div class ="form-actions">
<button type ="button" onclick = "affichernouveauclient()">nouveau client</button> 
   
   </div> 
 <div id ="nouveau-client" style ="display: none;">
    <div class ="form-wrapper">
    <h3> nouveau client</h3>
    <label for ="nom_client">nom :</label>
    <input type ="text" name ="nom_client" id ="nom_client" >
    </div>
    
    </div> 
    <div class="form-wrapper">
   <label for ="OBJET">OBJET :</label>
   <input type="text" name ="OBJET" id ="OBJET" required>
   </div>
    <script>
    function affichernouveauclient() {
        document.getElementById("nouveau-client").style.display = "block";
    }
    </script>
    <div class="form-wrapper">
                <label for="num_products">Nombre de produits:</label>
                <input type="number" name="num_products" id="num_products" min="1" required>
            </div>
            <table id="product_table">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>PU</th>
                        <th>Quantité</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Product rows will be added here dynamically -->
                </tbody>
            </table>
            <div class="form-actions">
                <button type="button" onclick="addProductRow()">Ajouter un produit</button>
                <button type="submit">Enregistrer</button>
            </div>
        </form>

        <script>
            function addProductRow() {
                var num_products = parseInt(document.getElementById("num_products").value);
                var table = document.getElementById("product_table");
                var tbody = table.getElementsByTagName("tbody")[0];

                // Clear existing rows
                while (tbody.rows.length > 0) {
                    tbody.deleteRow(0);
                }

                // Add new rows
                for (var i = 0; i < num_products; i++) {
                    var row = tbody.insertRow();
                    var cell1 = row.insertCell(0);
                    var cell2 = row.insertCell(1);
                    var cell3 = row.insertCell(2);
            

                    cell1.innerHTML = "<input type='text' name='désignation[]' required>";
                    cell2.innerHTML = "<input type='number' name='PU[]' required>";
                    cell3.innerHTML = "<input type='number' name='Quantité[]' required>";
        
                }
            }

            document.getElementById('form').addEventListener('submit', function(event) {
                event.preventDefault();

                // Sanitization and validation
                var num_products = parseInt(document.getElementById("num_products").value);
                var designations = document.getElementsByName("désignation[]");
                var pus = document.getElementsByName("PU[]");
                var quantities = document.getElementsByName("Quantité[]");


                for (var i = 0; i < num_products; i++) {
                    if (!designations[i].value.trim() || !pus[i].value || !quantities[i].value) {
                        alert('Veuillez remplir tous les champs obligatoires.');
                        return;
                    }

                    var pu = parseFloat(pus[i].value);
                    var quantity = parseFloat(quantities[i].value);
        
                }

                this.submit();
            });
        </script>
    </body>
</html>
</script>
<script>
    document.getElementById('formulaire').addEventListener('submit', function(event) {
        // Validation des champs obligatoires
        if (!document.getElementById('dates').value || !document.getElementById('OBJET').value || !document.getElementById('désignation').value || !document.getElementById('Quantité').value || !document.getElementById('PU').value || !document.getElementById('code').value) {
            alert('Veuillez remplir tous les champs obligatoires.');
            event.preventDefault();
            return;
        }   
    });
</script>
<script>
    document.getElementById('dates').value = '<?php echo $currentDate; ?>';
    </script>
</body>
</html> 