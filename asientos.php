<?php
// =====================
// 1) Conexión a la BD
// =====================
include "conexion.php";

// ID único de la función (película+día+cine)
$funcion = $_GET['cine'] . "_" . $_GET['dia'] . "_Parasitos";

// =====================
// 2) Traer asientos ocupados
// =====================
$ocupados = [];
$sql = "SELECT asiento FROM asientos_ocupados WHERE funcion_id = '$funcion'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $ocupados[] = $row['asiento'];
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Elegir asientos - Cinefilos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar"></header>

<div class="pasos-compra">
  <span class="paso">1. Tickets</span>
  <span class="paso activo">2. Ubicaciones</span>
  <span class="paso">3. Datos</span>
</div>

<main class="contenedor-compra">
  <section class="bloque-compra">
    <h2>Seleccione sus ubicaciones</h2>

    <div class="mapa-asientos">
      <div class="pantalla">PANTALLA</div>

      <div class="grid-asientos">
      <?php
      // 10 filas (A-J)
      $filas = ["A","B","C","D","E","F","G","H","I","J"];

      // 12 asientos por fila
      for ($f = 0; $f < count($filas); $f++) {
          $fila = $filas[$f];

          for ($n = 1; $n <= 12; $n++) {
              $codigo = $fila.$n;

              $clase = in_array($codigo, $ocupados) ? "asiento ocupado" : "asiento";

              echo "<div class='$clase' data-asiento='$codigo'></div>";
          }
      }
      ?>
      </div>

      <div class="leyenda-asientos">
        <div class="leyenda-item">
          <span class="asiento"></span> Disponible
        </div>
        <div class="leyenda-item">
          <span class="asiento ocupado"></span> Ocupado
        </div>
        <div class="leyenda-item">
          <span class="asiento seleccionado"></span> Seleccionado
        </div>
      </div>
    </div>

    <!-- ENVÍO A pago.php -->
    <form action="pago.php" method="GET">
      <input type="hidden" name="sala" value="<?= $_GET['sala'] ?>">
      <input type="hidden" name="formato" value="<?= $_GET['formato'] ?>">
      <input type="hidden" name="idioma" value="<?= $_GET['idioma'] ?>">
      <input type="hidden" name="dia" value="<?= $_GET['dia'] ?>">
      <input type="hidden" name="cine" value="<?= $_GET['cine'] ?>">
      <input type="hidden" name="promo" value="<?= $_GET['promo'] ?>">
      <input type="hidden" name="general" value="<?= $_GET['general'] ?>">

      <!-- Aquí mando los asientos elegidos -->
      <input type="hidden" name="asientos" id="asientosSeleccionados">

      <button class="btn-continuar" onclick="guardarAsientos()">Continuar</button>
    </form>

  </section>

  <aside class="resumen-compra">
    <h3>Resumen</h3>
    <p><strong>Película:</strong> Parasitos</p>
    <p><strong>Cine:</strong> <?= $_GET['cine'] ?></p>
    <p><strong>Fecha:</strong> <?= $_GET['dia'] ?></p>
    <p><strong>Entradas:</strong> Promo <?= $_GET['promo'] ?> / General <?= $_GET['general'] ?></p>
  </aside>
</main>

<script src="script.js"></script>

<script>
// Guarda lo seleccionado por JS
function guardarAsientos() {
    const seleccionados = document.querySelectorAll('.asiento.seleccionado');
    let lista = [];

    seleccionados.forEach(a => lista.push(a.dataset.asiento));

    document.getElementById('asientosSeleccionados').value = lista.join(',');
}
</script>

</body>
</html>
