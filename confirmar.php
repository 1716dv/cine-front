<?php
include "conexion.php";

// ===========================
// 1) RECIBIR LOS DATOS
// ===========================
$pelicula = $_POST["pelicula"];
$cine     = $_POST["cine"];
$dia      = $_POST["dia"];
$sala     = $_POST["sala"];
$formato  = $_POST["formato"];
$idioma   = $_POST["idioma"];
$entradas = $_POST["entradas"];

$asientos = $_POST["asientos"];   // Ej: "A5,A6"
$listaAsientos = explode(",", $asientos);

// Datos del cliente
$nombre   = $_POST["nombre"];
$email    = $_POST["email"];
$telefono = $_POST["telefono"];

// Datos tarjeta
$tarjeta     = $_POST["tarjeta"];
$titular     = $_POST["titular"];
$vencimiento = $_POST["vencimiento"];
$cvv         = $_POST["cvv"];

// Total
$total = $_POST["total"] ?? 0;

// ===========================
// 2) GUARDAR COMPRA COMPLETA
// ===========================
$sqlCompra = "INSERT INTO compras 
(pelicula, cine, dia, sala, formato, idioma, entradas, asientos, nombre, email, telefono, tarjeta, titular, vencimiento, total)
VALUES 
('$pelicula', '$cine', '$dia', '$sala', '$formato', '$idioma', '$entradas', '$asientos', '$nombre', '$email', '$telefono', '$tarjeta', '$titular', '$vencimiento', '$total')";

mysqli_query($conn, $sqlCompra);

// ID de la compra recién creada
$compra_id = mysqli_insert_id($conn);

// ===========================
// 3) GUARDAR ASIENTOS OCUPADOS
// ===========================
foreach ($listaAsientos as $a) {
    $a = trim($a);
    if ($a != "") {
        $sqlAsiento = "INSERT INTO asientos_ocupados (funcion_id, asiento) 
                       VALUES ('$compra_id', '$a')";
        mysqli_query($conn, $sqlAsiento);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Compra confirmada</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="contenedor-compra" style="text-align:center; margin-top:120px;">
  <h1 style="color:#FF6E58;">¡Compra confirmada! 🎉</h1>
  <p>Gracias, <strong><?php echo $nombre; ?></strong></p>

  <p>Se enviará un correo a: <strong><?php echo $email; ?></strong></p>
  
  <p><strong>Asientos confirmados:</strong> <?php echo $asientos; ?></p>
  <p><strong>Total pagado:</strong> $<?php echo $total; ?></p>

  <a href="index.html" class="btn-continuar" style="margin-top:20px;">Volver al inicio</a>
</div>

</body>
</html>
