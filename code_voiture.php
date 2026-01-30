<?php
session_start();
include('connexion.php');

if (!isset($_SESSION['usn'])) {
   
$mle = $_POST['mle'];
$marque = $_POST['marque'];
$coleur = $_POST['coleur'];
$date = date('Y-m-d H:i:s');
$cin = $_POST['cin'];
$ajout_propr = mysqli_query($conn, "insert into 
         voiture(mle,marque,coleur,date,cin)
         values('$mle','$marque','$coleur','$date','$cin');
         ");
if ($ajout_propr) {
   echo "<script> window.location.href='voiture.php';</script>";
} else {
   echo "erreur";
}

} else {
   echo "<script> window.location.href='index.php';</script>";
}



?>