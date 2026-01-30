<?php
session_start();
include 'connexion.php';
    if(isset($_SESSION['usn'])){
    $cin = $_GET['cin'];
    $delet=mysqli_query($conn,"delete from propriétaire where cin='$cin'");
    if($delet){
        echo "<script> window.location.href='delete_donner.php';</script>";
    }else{
        echo "Erreur lors de la suppression.";
    }
    }else{
        echo "<script> window.location.href='index.php';</script>";
    }
?>

