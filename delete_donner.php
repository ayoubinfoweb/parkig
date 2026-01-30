
<?php
include 'connexion.php';
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir CIN</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php include 'header.php'; ?>  
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center text-primary mb-4">Choisir un CIN</h2>

            <form action="code_delete.php" method="get">
                <div class="mb-3">
                    <label for="cin" class="form-label">CIN :</label>
                    <select class="form-select" name="cin" id="cin" required>
                        <option value="">-- Sélectionner CIN --</option>
                    
                        <?php
                        $result = $conn->query("SELECT DISTINCT cin ,nom FROM propriétaire");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['cin'] . "'>" . $row['cin'] . " - " . $row['nom'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                    <a href="propriétaire.php" class="btn btn-secondary">⬅ Retour</a>

                </div>
                            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>