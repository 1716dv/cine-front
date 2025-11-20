<?php
include "conexion.php";

$id_funcion = $_GET["funcion"]; // viene desde tickets.php

$sql = "SELECT asiento FROM reservas WHERE id_funcion = $id_funcion";
$result = $conn->query($sql);

$ocupados = [];

while ($row = $result->fetch_assoc()) {
    $ocupados[] = $row["asiento"];
}
?>
