<?php
$host = "localhost";
$user = "root";
$pass = "root";   
$db   = "cinefilos";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
