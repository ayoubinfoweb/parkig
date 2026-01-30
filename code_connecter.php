<?php
session_start();
include("connexion.php");

$usn = $_POST['usn'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM login WHERE usn = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $usn);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['usn'] = $row['usn'];
    if (password_verify($pass, $row['pass'])) {
        echo "<script> window.location.href='propriétaire.php';</script>";
    } else {
        echo "Mot de passe incorrect.";
    }
}