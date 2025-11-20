<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle de película - Cinefilos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <div class="contenedor">
      <div class="nav-izquierda">
        <div class="logo">
          <img src="logo.png" alt="Logo">
          <span>CINEFILOS</span>
        </div>
      </div>

      <nav class="nav-centro">
        <ul>
          <li><a href="index.html">INICIO</a></li>
          <li><a href="cartelera.html">CARTELERA</a></li>
          <li><a href="ayuda.html">AYUDA</a></li>
        </ul>
      </nav>

      <div class="nav-derecha">
        <label for="icono-busqueda" class="icono-busqueda">
          <img src="search.png" alt="Buscar">
        </label>
        <input type="checkbox" id="icono-busqueda">
        <div class="caja-busqueda">
          <input type="text" id="buscador" placeholder="Buscar película...">
        </div>
      </div>
    </div>
  </header>

  <!-- FORMULARIO -->
  <form action="tickets.php" method="GET">

    <!-- Hidden inputs -->
    <input type="hidden" name="sala" id="sala">
    <input type="hidden" name="formato" id="formato">
    <input type="hidden" name="idioma" id="idioma">
    <input type="hidden" name="dia" id="dia">
    <input type="hidden" name="cine" id="cine">

    <!-- CONTENIDO DETALLE -->
    <main class="detalle-pelicula">
      <div class="detalle-contenedor">

        <!-- IMAGEN -->
        <div class="detalle-imagen">
          <img src="imagenes/parasite.jpg" alt="Parasitos">
        </div>

        <!-- DISPONIBILIDAD -->
        <section class="disponibilidad">
          <h2>Elegir película por:</h2>

          <!-- SALAS -->
          <div class="filtros">
            <div class="grupo">
              <span class="titulo">Salas:</span>
              <button type="button" onclick="sel('sala','Classic', this)">Classic</button>
              <button type="button" onclick="sel('sala','GC', this)">GC</button>
              <button type="button" onclick="sel('sala','4D', this)">4D</button>
              <button type="button" onclick="sel('sala','MS', this)">MS</button>
              <button type="button" onclick="sel('sala','Todos', this)" class="todos">Todos</button>
            </div>

            <!-- FORMATO -->
            <div class="grupo">
              <span class="titulo">Formato:</span>
              <button type="button" onclick="sel('formato','2D', this)">2D</button>
              <button type="button" onclick="sel('formato','3D', this)">3D</button>
              <button type="button" onclick="sel('formato','Todos', this)" class="todos">Todos</button>
            </div>

            <!-- IDIOMA -->
            <div class="grupo">
              <span class="titulo">Idioma:</span>
              <button type="button" onclick="sel('idioma','Subtitulado', this)">Subtitulado</button>
              <button type="button" onclick="sel('idioma','Español', this)">Español</button>
              <button type="button" onclick="sel('idioma','Todos', this)" class="todos">Todos</button>
            </div>
          </div>

          <!-- DÍAS -->
          <div class="dias">
            <button type="button" onclick="sel('dia','Hoy', this)" class="activo">Hoy</button>
            <button type="button" onclick="sel('dia','Mañana', this)">Mañana</button>
            <button type="button" onclick="sel('dia','Viernes', this)">Viernes</button>
            <button type="button" onclick="sel('dia','Sábado', this)">Sábado</button>
            <button type="button" onclick="sel('dia','Domingo', this)">Domingo</button>
            <button type="button" onclick="sel('dia','Lunes', this)">Lunes</button>
            <button type="button" onclick="sel('dia','Martes', this)">Martes</button>
          </div>

          <!-- CINES -->
          <div class="cines">
            <button type="button" onclick="sel('cine','Recoleta', this)" class="cine">Cinépolis Recoleta</button>
            <button type="button" onclick="sel('cine','Pilar', this)" class="cine">Cinépolis Pilar</button>
            <button type="button" onclick="sel('cine','Rosario', this)" class="cine">Cinépolis Rosario</button>
            <button type="button" onclick="sel('cine','Mendoza', this)" class="cine">Cinépolis Mendoza</button>
            <button type="button" onclick="sel('cine','Neuquén', this)" class="cine">Cinépolis Neuquén</button>
          </div>
        </section>

        <!-- INFO -->
        <div class="detalle-info">
          <h1>Parasitos</h1>

          <p class="detalle-datos">
            <strong>Género:</strong> Acción / Drama · 
            <strong>Duración:</strong> 130 min · 
            <strong>Clasificación:</strong> +16
          </p>

          <p class="detalle-sinopsis">Tanto Gi Taek como su familia están sin trabajo...</p>

          <div class="detalle-botones">
            <a href="index.html" class="btn-volver">← Volver a la cartelera</a>
            <button type="submit" class="btn-comprar">Comprar entradas</button>
          </div>
        </div>

      </div>
    </main>

  </form>

  <!-- FOOTER -->
  <footer class="pie-pagina">
    <div class="contenedor-footer">
      <div class="columna">
        <h3>Cinefilos</h3>
        <p>Tu espacio para descubrir los últimos estrenos.</p>
      </div>
      <div class="columna">
        <h3>Enlaces rápidos</h3>
        <ul>
          <li><a href="index.html">Inicio</a></li>
          <li><a href="cartelera.html">Cartelera</a></li>
          <li><a href="ayuda.html">Ayuda</a></li>
        </ul>
      </div>
      <div class="columna">
        <h3>Contacto</h3>
        <p>📍 Buenos Aires, Argentina</p>
        <p>📧 contacto@cinefilos.com</p>
      </div>
    </div>
    <div class="copy">
      <p>&copy; 2025 Cinefilos — Todos los derechos reservados.</p>
    </div>
  </footer>

  <!-- Tus scripts generales -->
  <script src="script.js"></script>

  <!-- Función sel asegurable acá -->
 <script>
function sel(campo, valor, boton) {
  document.getElementById(campo).value = valor;
  boton.classList.add("activo");
}
function sel(campo, valor, boton) {

  // 1) Guardar valor
  document.getElementById(campo).value = valor;

  // 2) Quitar "activo" de todos los botones de ese grupo
  const padre = boton.parentElement;
  const botones = padre.querySelectorAll("button");

  botones.forEach(b => b.classList.remove("activo"));

  // 3) Marcar solo el seleccionado
  boton.classList.add("activo");
}

// 4) CARGAR VALORES POR DEFECTO (necesario sí o sí)
document.getElementById("sala").value = "Classic";
document.getElementById("formato").value = "2D";
document.getElementById("idioma").value = "Subtitulado";
document.getElementById("dia").value = "Hoy";
document.getElementById("cine").value = "Recoleta";
</script>

  </script>
</body>
</html>
