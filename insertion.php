 <?php 
 include('connexion.php');
 
            $cin=$_POST['cin'];
            $nom=$_POST['nom'];
            $tel=$_POST['tel'];
        $ajout_propr=mysqli_query($conn,"insert  into 
         propriétaire(cin,nom,tel)
         values('$cin','$nom','$tel')
         ");
         if($ajout_propr){echo"succse";}    
         else{echo"erreur";}

       
         ?>