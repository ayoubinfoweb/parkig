<nav>

<ul>

<li class="logo ">parking</li>
<li><a href="index.php">proprietaire</a></li>
<li><a href="voiture.php">voiture</a> </li>
<li><a href="delete_donner.php">supprimer </a> </li>
<li><a href="update_donner.php">modifier </a></li>
<li><a href="tiket.php">tiket</a></li>
</ul>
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