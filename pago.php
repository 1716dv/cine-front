<?php
// =====================
// 1) RECIBIR DATOS
// =====================
$pelicula = "Parasitos"; // manual por ahora

$sala    = $_GET["sala"] ?? "";
$formato = $_GET["formato"] ?? "";
$idioma  = $_GET["idioma"] ?? "";
$dia     = $_GET["dia"] ?? "";
$cine    = $_GET["cine"] ?? "";

$promo   = $_GET["promo"] ?? 0;
$general = $_GET["general"] ?? 0;
$asientos = $_GET["asientos"] ?? "";

$totalEntradas = $promo + $general;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos personales - Cinefilos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar"></header>

<div class="pasos-compra">
  <span class="paso">1. Tickets</span>
  <span class="paso">2. Ubicaciones</span>
  <span class="paso activo">3. Datos</span>
</div>

<main class="contenedor-compra">
  <section class="bloque-compra">
    <h2>Datos personales y pago</h2>
    <p>Completá tus datos y confirmá la compra.</p>

<form action="confirmar.php" method="POST" class="form-datos">

  <h3>Datos personales</h3>

  <label>Nombre y apellido*</label>
  <input type="text" name="nombre" required>

  <label>Email*</label>
  <input type="email" name="email" required>

  <label>Teléfono*</label>
  <input type="tel" name="telefono" required>

  <h3>Datos de la tarjeta</h3>

  <label>Número de tarjeta*</label>
  <input type="text" name="tarjeta" maxlength="19" required>

  <label>Nombre del titular*</label>
  <input type="text" name="titular" required>

  <div class="fila-pago">
    <div>
      <label>Vencimiento*</label>
      <input type="text" name="vencimiento" maxlength="5" required>
    </div>
    <div>
      <label>CVV*</label>
      <input type="password" name="cvv" maxlength="4" required>
    </div>
  </div>

  <!-- CAMPOS OCULTOS -->
  <input type="hidden" name="pelicula" value="<?= $pelicula ?>">
  <input type="hidden" name="sala" value="<?= $sala ?>">
  <input type="hidden" name="formato" value="<?= $formato ?>">
  <input type="hidden" name="idioma" value="<?= $idioma ?>">
  <input type="hidden" name="dia" value="<?= $dia ?>">
  <input type="hidden" name="cine" value="<?= $cine ?>">
  <input type="hidden" name="promo" value="<?= $promo ?>">
  <input type="hidden" name="general" value="<?= $general ?>">
  <input type="hidden" name="asientos" value="<?= $asientos ?>">
  <input type="hidden" name="total" value="17200">


  <br>
  <label>
    <input type="checkbox" required> Acepto términos y condiciones
  </label>

  <button type="submit" class="btn-continuar">Confirmar compra</button>

</form>

  </section>


  <aside class="resumen-compra">
    <h3>Resumen</h3>

    <p><strong>Película:</strong> <?= $pelicula ?></p>
    <p><strong>Cine:</strong> <?= $cine ?></p>
    <p><strong>Fecha:</strong> <?= $dia ?></p>
    <p><strong>Entradas:</strong> <?= $totalEntradas ?> total</p>
    <p><strong>Promo:</strong> <?= $promo ?></p>
    <p><strong>General:</strong> <?= $general ?></p>

    <p><strong>Asientos:</strong> <?= $asientos ?></p>

    <hr>

    <p><strong>Total:</strong> Se calcula después</p>
  </aside>
</main>

<script src="script.js"></script>
</body>
</html>
