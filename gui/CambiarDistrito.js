function CambiarDistrito(){

  // Realizar la petición AJAX
  fetch('CambiarDistrito.php', {
    method: 'POST',
  })
  .then(response => response.json())
  .then(data => {
    // Manejar la respuesta desde PHP
    if (data.distrito) {
      // Actualizar el texto en la página con el nuevo distrito
      document.getElementById('sistema-distrito').innerHTML = "Distrito: " + data.nombre_distrito + ".";
      document.getElementById('boton-cambio-distrito').innerHTML = "<i class='bi bi-arrow-clockwise'></i> Cambiar a " + data.distrito_viejo;
      console.log(data.distrito);
    } else {
      // Manejar algún error
      console.log(data.error);
    }
  })
  .catch(error => {
    // Manejar errores de la petición AJAX
    console.log("error");
  });
}