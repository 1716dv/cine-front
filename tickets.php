<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Comprar tickets - Cinefilos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <!-- Poné acá tu navbar completo igual que siempre -->
  </header>

  <!-- PASOS -->
  <div class="pasos-compra">
    <span class="paso activo">1. Tickets</span>
    <span class="paso">2. Ubicaciones</span>
    <span class="paso">3. Datos</span>
  </div>

  <!-- FORM QUE ENVÍA A ASIENTOS -->
  <form id="formTickets" action="asientos.php" method="GET">

    <!-- DATOS RECIBIDOS DE pelicula.php -->
    <input type="hidden" name="sala" value="<?= $_GET['sala'] ?? '' ?>">
    <input type="hidden" name="formato" value="<?= $_GET['formato'] ?? '' ?>">
    <input type="hidden" name="idioma" value="<?= $_GET['idioma'] ?? '' ?>">
    <input type="hidden" name="dia" value="<?= $_GET['dia'] ?? '' ?>">
    <input type="hidden" name="cine" value="<?= $_GET['cine'] ?? '' ?>">

    <main class="contenedor-compra">

      <!-- BLOQUE PRINCIPAL (izquierda) -->
      <section class="bloque-compra">

        <h2>Parasitos</h2>

        <p>
          <strong>Función:</strong> 
          <?= $_GET['dia'] ?? '' ?> · <?= $_GET['cine'] ?? '' ?>
        </p>

        <p style="margin-top:10px;">Seleccione la cantidad y tipo de tickets.</p>

        <table class="tabla-tickets">
          <thead>
            <tr>
              <th>Tipo de ticket</th>
              <th>Costo</th>
              <th>Cantidad</th>
            </tr>
          </thead>

          <tbody>
            <tr>
              <td>Promo 50% Descuento</td>
              <td>$ 7.800</td>
              <td>
                <input type="number" name="promo" min="0" max="6" value="1">
              </td>
            </tr>

            <tr>
              <td>Entrada general</td>
              <td>$ 15.600</td>
              <td>
                <input type="number" name="general" min="0" max="6" value="0">
              </td>
            </tr>
          </tbody>
        </table>

        <button type="submit" class="btn-continuar">Continuar</button>
      </section>

      <!-- RESUMEN (derecha) -->
      <aside class="resumen-compra">
        <h3>Sus compras</h3>

        <p><strong>Película:</strong> Parasitos</p>

        <p><strong>Cine:</strong> <?= $_GET['cine'] ?? '' ?></p>

        <p><strong>Fecha:</strong> <?= $_GET['dia'] ?? '' ?></p>

        <hr style="border-color:#333; margin:10px 0;">

        <p><strong>Total aproximado:</strong> (se calculará en pago)</p>
      </aside>

    </main>

  </form>

  <!-- FOOTER -->
  <footer class="pie-pagina"></footer>

<script>
/* VALIDACIÓN BÁSICA PARA EVITAR 0 ENTRADAS */
document.getElementById("formTickets").addEventListener("submit", function(e) {
  let promo = parseInt(document.querySelector('input[name="promo"]').value) || 0;
  let general = parseInt(document.querySelector('input[name="general"]').value) || 0;
  let total = promo + general;

  if (total === 0) {
    e.preventDefault();
    alert("Debes seleccionar al menos 1 entrada.");
  }
});
</script>

</body>
</html>
