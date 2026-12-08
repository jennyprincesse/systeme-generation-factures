<!DOCTYPE html>
<html>
<head></head>
<style>
    .view-details{
        background-color: #4CAF50;
        color:white;
        border: none;
        padding: 8px 16PX;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size:14px;
        cursor: pointer;
        border-radius: 4px;
    }
    .view-details:hover{
        background-color: #45a049;
    }
</style>

    <body>


<table border="1px" width ="900px">
        <tr>
            <th>code</th>
            <th>id</th>
            <th>désignation</th>
            <th>Quantité</th>
            <th>PU</th>
            <th>montant</th>
            <th>action</th>
            
</tr>
<tbody>
 
<?php
$serveur = "localhost";
 $login = "root";
 $pass = "";

 $connexion =new PDO("mysql:host=$serveur;dbname=mytable;charset=utf8",$login,$pass);
 $requete=$connexion ->prepare("SELECT * FROM datatools ");
 $requete ->execute();
 $contacts = $requete -> fetchAll();

 
 foreach($contacts as $contact):?>
 
    <?= '<tr>
    <td>'.$contact['code'].'</td>
    <td>'.$contact['id'].'</td>
    <td>'.$contact['designation'].'</td>
    <td>'.$contact['Quantité'].'</td>
    <td>'.$contact['PU'].'</td>
    <td>'.$contact['montant'].'</td>'
    ?>
    <td><a href ="table.php?code=<?php echo $contact['code']?>" class="view-details"> voir détails</a></td>
    </tr>
 <?php endforeach   ?>



<tr >
    <td colspan="5">TOTAL</td>
    <td><?php $serveur = "localhost";
$pass = "";
$dbname = "";
$login ="root";
try{

$connexion = new PDO("mysql:host=$serveur;dbname=mytable",$login,$pass);
$connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$all = "SELECT SUM(montant) FROM datatools  ";

$requete = $connexion -> prepare ($all);

$requete -> execute();
$resultat=$requete -> fetchcolumn(); 
 echo $resultat;

}
catch(PDOException $e){
echo "echec connexion" .$e -> getmessage();
}?></td>
    <td><a href ="table.php?id=<?php echo $contact['id']?>" class="view-details"> voir détails</a></td>
</tr>
 </tbody>

</table>
 </body>
 

    </html>
    

