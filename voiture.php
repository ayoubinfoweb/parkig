
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Document</title>
</head>

<body>
    <?php include('connexion.php'); ?>
    <?php include('header.php'); ?>
    <section>
        <h1>ajouter un voiture</h1>
       
        <form action=" code_voiture.php" method="post">
            <input type="text" name="mle" placeholder="mle">
            <input type="text" name="marque" placeholder="marque">
            <input type="text" name="coleur" placeholder="couleur">

            <select name="cin">
                <?php
                $cin = mysqli_query($conn, "select*from propriétaire");
                while ($data_cin = mysqli_fetch_assoc($cin)) {

                    ?>

                    <option value="<?php echo $data_cin['cin'] ?>"><?php echo $data_cin['cin'] ."_".  $data_cin['nom']?></option>
            <?php } ?>
             </select>

            <input type="submit" name="btn2" value="sauvgarder">




        </form>


       

    </section>
</body>

</html>
<style>
    section {
        width: 450px;
        margin: 50px auto;
        padding: 25px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        font-family: Arial, sans-serif;
    }

    section h1 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="email"] {
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    form input[type="text"]:focus,
    form input[type="number"]:focus,
    form input[type="email"]:focus {
        border-color: #0000;
        /* Violet */
        box-shadow: 0 0 6px #c79bff;
        outline: none;
    }

    form input[type="submit"] {
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #6a0dad;
        /* Violet */
        color: #fff;
        font-size: 17px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    form input[type="submit"]:hover {
        background: #570c9e;
    }
</style>