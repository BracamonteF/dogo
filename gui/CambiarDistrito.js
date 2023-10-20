function CambiarDistrito() {

  // Realizar la petición AJAX
  fetch('CambiarDistrito.php', {
    method: 'POST',
  })
    .then(response => response.json())
    .then(data => {
      // Manejar la respuesta desde PHP
      if (data.distrito) {
        // Actualizar el texto en la página con el nuevo distrito
        if (jumbo.classList.contains("jumbo-sede")) {
          document.getElementById('ubicacion').innerHTML = "Distrito " + data.nombre_distrito;
          document.getElementById('footer_distrito').innerHTML = "Usted está en: <b>Distrito " + data.nombre_distrito + "</b>";
        } else if (jumbo.classList.contains("jumbo-distrito")) {
          document.getElementById('ubicacion').innerHTML = "Sede Central";
          document.getElementById('footer_distrito').innerHTML = "Usted está en: <b>" + data.nombre_distrito + "</b>";
        }

        document.getElementById('boton-cambio-distrito').innerHTML = "<i class='bi bi-arrow-clockwise'></i> Cambiar a " + data.distrito_viejo;

        if (jumbo.classList.contains("jumbo-sede")) {
          // Si tiene la clase "jumbo-sede", cambia a "jumbo-distrito"
          jumbo.classList.remove("jumbo-sede");
          jumbo.classList.add("jumbo-distrito");
        } else if (jumbo.classList.contains("jumbo-distrito")) {
          // Si tiene la clase "jumbo-distrito", cambia a "jumbo-sede"
          jumbo.classList.remove("jumbo-distrito");
          jumbo.classList.add("jumbo-sede");
        }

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