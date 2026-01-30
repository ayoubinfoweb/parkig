<?php
session_start();
include('connexion.php');
if (!isset($_SESSION['usn'])) {

$cin = $_GET["cin"] ?? '';

if (!$cin) {
    die("Aucun CIN sélectionné !");
}

$stmt = $conn->prepare("SELECT * FROM voiture WHERE cin = ?");
$stmt->bind_param("s", $cin);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Aucun voiture trouvé !");
}

$data = $result->fetch_assoc();

} else {
    echo "<script> window.location.href='index.php';</script>";
}


?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Rendez-vous</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center text-primary mb-4">Fiche du voiture parking</h2>

            <div class="mb-3">
                <p><strong>CIN :</strong> <?= $data['cin']; ?></p>
                <p><strong>Matricule :</strong> <?= $data['mle']; ?></p>
                <p><strong>Marque :</strong> <?= $data['marque']; ?></p>
                <p><strong>Couleur :</strong> <?= $data['coleur']; ?></p>
                <p><strong>Date :</strong> <?= $data['date']; ?></p>
            </div>

            <div class="text-center no-print mt-3">
                <button class="btn btn-success me-2" onclick="window.print()">Imprimer</button>
                <a href="tiket.php" class="btn btn-secondary">⬅ Retour</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
<style>
    @media print {
        .no-print {
            display: none;
        }
    }
</style>

</html>