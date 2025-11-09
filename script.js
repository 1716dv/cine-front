// === SLIDER PRINCIPAL (solo si existe en la página) ===
const diapositivas = document.querySelectorAll('.slide');
const contenedorPuntos = document.querySelector('.puntos');
const botonAnterior = document.querySelector('.anterior');
const botonSiguiente = document.querySelector('.siguiente');

if (diapositivas.length > 0 && contenedorPuntos && botonAnterior && botonSiguiente) {
  let actual = 0;

  // Mostrar diapositiva según el índice
  function mostrarDiapositiva(indice) {
    diapositivas.forEach((diapositiva, i) => {
      diapositiva.style.display = i === indice ? 'block' : 'none';
    });
    actualizarPuntos(indice);
  }

  // Crear puntos del slider principal
  diapositivas.forEach((_, i) => {
    const punto = document.createElement('span');
    punto.addEventListener('click', () => moverASlide(i));
    contenedorPuntos.appendChild(punto);
  });

  const puntos = contenedorPuntos.querySelectorAll('span');

  function actualizarPuntos(indice) {
    puntos.forEach((punto, i) => {
      punto.classList.toggle('activo', i === indice);
    });
  }

  function moverASlide(indice) {
    actual = (indice + diapositivas.length) % diapositivas.length;
    mostrarDiapositiva(actual);
  }

  botonAnterior.addEventListener('click', () => moverASlide(actual - 1));
  botonSiguiente.addEventListener('click', () => moverASlide(actual + 1));

  setInterval(() => {
    moverASlide(actual + 1);
  }, 5000);

  mostrarDiapositiva(actual);
}


// === CAMBIO DE NAVBAR AL HACER SCROLL ===
window.addEventListener('scroll', function() {
  const barra = document.querySelector('.navbar');
  barra.classList.toggle('solid', window.scrollY > 50);
});

// === SLIDERS HORIZONTALES REUTILIZABLES ===
const contenedoresSlider = document.querySelectorAll('.contenedor-slider');

contenedoresSlider.forEach(contenedor => {
  const slider = contenedor.querySelector('.slider-horizontal');
  const btnAnterior = contenedor.querySelector('.anterior');
  const btnSiguiente = contenedor.querySelector('.siguiente');

  if (!slider || !btnAnterior || !btnSiguiente) return;

  btnSiguiente.addEventListener('click', () => {
    slider.scrollBy({ left: 250, behavior: 'smooth' });
  });

  btnAnterior.addEventListener('click', () => {
    slider.scrollBy({ left: -250, behavior: 'smooth' });
  });
});

// === SELECCIÓN DE ASIENTOS (FRONT SIMPLE) ===
const asientos = document.querySelectorAll('.asiento:not(.ocupado)');

asientos.forEach(asiento => {
  asiento.addEventListener('click', () => {
    asiento.classList.toggle('seleccionado');
  });
});