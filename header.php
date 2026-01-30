<?php session_start(); ?>

<nav>

<ul>
<?php if (isset($_SESSION['usn'])) { ?>
<li class="logo ">parking</li>
<li><a href="propriétaire.php">propriétaire</a></li>
<li><a href="voiture.php">voiture</a> </li>
<li><a href="delete_donner.php">supprimer </a> </li>
<li><a href="update_donner.php">modifier </a></li>
<li><a href="tiket.php">ticket</a></li>
<li><a href="logout.php">déconnexion</a></li>
</ul>
<?php }else{echo "<script> window.location.href='index.php';</script>";} ?>
</nav>

<style>

    nav {
    background:blue;
    padding: 10px 20px;
}

nav ul {
    list-style: none;
    display: flex;
    align-items: center;
    margin: 0;
    padding: 0;
}

nav ul li {
    margin-right: 20px;
}

nav ul li.logo {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    margin-right: auto; /* pousse les autres liens à droite */
    text-transform: uppercase;
}

nav ul li a {
    text-decoration: none;
    color: #fff;
    padding: 8px 14px;
    transition: 0.3s;
    border-radius: 5px;
    font-size: 16px;
}

nav ul li a:hover {
    background: #555;
}







</style>