<?php
session_start();
include('connexion.php');

if (!isset($_SESSION['usn'])) {
$usn = $_POST['usn'];
$pass = password_hash($_POST['pass'], PASSWORD_BCRYPT);

$sql = "INSERT INTO login (usn, pass) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $usn, $pass);
    mysqli_stmt_execute($stmt);
    echo "<script> window.location.href='index.php';</script>";
} else {
    echo "Erreur SQL";
}
  }else{
   echo "<script> window.location.href='index.php';</script>";
}

?>
