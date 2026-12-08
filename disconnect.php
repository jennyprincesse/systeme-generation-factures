<?php
session_start(); 
session_destroy();

// if(isset($_SESSION['user'])){
//     session_destroy($_SESSION['user']); 
     header("Location:index.php");
//     exit();
// }
// else{
//  echo "welcome";   
// }

?> 
