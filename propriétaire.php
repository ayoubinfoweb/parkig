
<?php include 'connexion.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter Propriétaire</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<?php include('header.php'); ?>

<div class="container py-5">
    
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="text-center mb-4 text-primary">Ajouter un Propriétaire</h2>

            <div class="card shadow">
                <div class="card-body">

                    <form action="code_propriétaire.php" method="post">

                        <div class="mb-3">
                            <label class="form-label">CIN</label>
                            <input type="text" name="cin" class="form-control" placeholder="Entrer CIN" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" placeholder="Entrer Nom" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="tel" class="form-control" placeholder="Entrer Téléphone" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="btn" class="btn btn-primary">
                                Sauvegarder
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
