 <?php
session_start();
include('connexion.php');

if (isset($_SESSION['usn'])) {
    $cin = $_POST['cin'];
    $nom = $_POST['nom'];
    $tel = $_POST['tel'];
    $ajout_propr = mysqli_query($conn, "insert  into 
         propriétaire(cin,nom,tel)
         values('$cin','$nom','$tel')
         ");
         if($ajout_propr)
            echo "<script> window.location.href='propriétaire.php';</script>";
         else {
             echo "erreur";
         }
    } else {
        echo "<script> window.location.href='index.php';</script>";
    }
       ?>