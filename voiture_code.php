<?php
include('connexion.php');
$mle = $_POST['mle'];
$marque = $_POST['marque'];
$coleur = $_POST['coleur'];
$date = $_POST['date'];
$cin = $_POST['cin'];
$ajout_propr = mysqli_query($conn, "insert into 
         voiture(mle,marque,coleur,date,cin)
         values('$mle','$marque','$coleur','$date','$cin');
         ");
if ($ajout_propr) {
   header("Location: index.php");
} else {
   echo "erreur";
}



?>