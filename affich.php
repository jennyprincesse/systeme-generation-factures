<?php
 $serveur = "localhost";
 $login = "root";
 $pass = "";

 $connexion =new PDO("mysql:host=$serveur;dbname=mytable",$login,$pass);
 $requete=$connexion ->prepare("SELECT * FROM datatools");
 $excuteIsok = $requete ->execute();
 $contacts = $requete -> fetchAll();
 
            
            ?>
            <!DOCTYPE html>
<html>
    <head>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
        <meta charset="UFT-8">
        <title>result</title>
        <h1>LISTE DES FACTURES</h1>
        </head>
        <ul>
            <?php
            foreach($contacts as $contact):?>
            <li>
            <?= $contact['dates'] ?> : <?= $contact['CLIENT'] ?>  :  <?= $contact['OBJET'] ?>  : <?= $contact['Quantity'] ?>  :  <?= $contact['PU'] ?>  :  <?= $contact['code'] ?>  : <?= $contact['montant'] ?>   : <?= $contact['total'] ?>
            </li>
            <?php endforeach; ?>
            </ul>
   <body>
</body>
</html>


