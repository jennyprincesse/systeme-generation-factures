<!doctype html>
<html lang ="en">
    <head>
        <meta charset ="uft-8">
        <title>mes bases de donnée</title>
</head>
        <body>
            <center>
                <b>
                    <h1>
        <p>welcome here</p>
</h1>
</b>
</center>

            <?php
            
            function securiser($donnée){
                $donnée = strip_tags($donnée);
                $donnée = stripcslashes($donnée);
                $donnée = strip_tags($donnée);
                return $donnée;

            }
            $date = securiser($_POST['date']);
            $CLIENT = securiser( $_POST['CLIENT']);
            $OBJET = securiser($_POST['OBJET']);
            $Quantité = securiser($_POST['Quantité']);
            $PU  = securiser($_POST['PU']);
            $code = securiser($_POST['code']);

            echo $date.'<br/>';
            echo $CLIENT.'<br/>';
            echo $OBJET.'<br/>';
            echo $Quantité.'<br/>';
            echo $PU.'<br/>';
            echo $code.'<br/>';
            ?>
</body>
</html>