var images = document.querySelectorAll('.gallery img');
    var currentImageIndex = 0;

    function showNextImage() {
      // Ocultar imagen actual
      images[currentImageIndex].style.display = 'none';

      // Incrementar el índice de la imagen actual
      currentImageIndex++;

      // Si se llega al final, volver al principio
      if (currentImageIndex >= images.length) {
        currentImageIndex = 0;
      }

      // Mostrar la siguiente imagen
      images[currentImageIndex].style.display = 'block';
    }

    // Mostrar la primera imagen
    images[currentImageIndex].style.display = 'block';

    // Cambiar la imagen cada 3 segundos (3000 milisegundos)
    setInterval(showNextImage, 3000);