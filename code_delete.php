<?php
include 'connexion.php';
    $cin = $_GET['cin'];
    $delet=mysqli_query($conn,"delete from propriétaire where cin='$cin'");
    if($delet){
        header("Location: index.php");
    }else{
        echo "Erreur lors de la suppression.";
    }
?>

