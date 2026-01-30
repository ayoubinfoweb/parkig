
<?php
include 'connexion.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Choisir CIN</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php include 'header.php'; ?>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center text-primary mb-4">Modifier Rendez-vous</h2>

        <form action="code_update.php" method="post">

            <!-- CIN -->
            <div class="mb-3">
                <label class="form-label">CIN :</label>
                <select class="form-select" name="cin" required>
                    <option value="">-- Sélectionner CIN --</option>
                    <?php
                        $result = $conn->query("SELECT DISTINCT cin, nom FROM voiture JOIN propriétaire USING(cin)");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='".$row['cin']."'>".$row['cin']." - ".$row['nom']."</option>";
                        }
                    ?>
                </select>
            </div>
            <!-- Matricule -->
            <div class="mb-3">
                <input type="text" class="form-control" name="mle" placeholder="matricule" required>
            </div>

            <!-- Couleur -->
            <div class="mb-3">
                <input type="text" class="form-control" name="coleur" placeholder="couleur de voiture" required>
            </div>
            <!-- Marque -->
            <div class="mb-3">
                <input type="text" class="form-control" name="marque" placeholder="marque de voiture" required>
            </div>
            <!-- Heure -->
            <div class="mb-3">
                <input type="date" class="form-control" name="date" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="propriétaire.php" class="btn btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
