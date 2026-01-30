<?php
session_start();
include('connexion.php');

if (!isset($_SESSION['usn'])) {
    
$mle = $_POST['mle'];
$marque = $_POST['marque'];
$coleur = $_POST['coleur'];
$date = date('y-m-d ');
$cin = $_POST['cin'];
$update = mysqli_query($conn, "UPDATE propriétaire JOIN voiture USING(cin)
    SET mle='$mle', marque='$marque', coleur='$coleur', date='$date'
    WHERE cin='$cin'");

   } else {
       echo "<script> window.location.href='index.php';</script>";
   }


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mise à jour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow p-4">

            <?php if ($update): ?>

                <h2 class="text-success text-center">✔ Rendez-vous mis à jour avec succès</h2>
                <hr>

                <ul class="list-group">
                    <li class="list-group-item"><b>Patient :</b> <?= htmlspecialchars($mle); ?></li>
                    <li class="list-group-item"><b>Date :</b> <?= htmlspecialchars($date); ?></li>
                    <li class="list-group-item"><b>couleur :</b> <?= htmlspecialchars($coleur); ?></li>
                    <li class="list-group-item"><b>marque :</b> <?= htmlspecialchars($marque); ?></li>
                </ul>

            <?php else: ?>

                <h2 class="text-danger text-center">❌ Erreur lors de la mise à jour</h2>
                <p><?= $conn->error; ?></p>

            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="propriétaire.php" class="btn btn-primary">⬅ Retour à l'accueil</a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>