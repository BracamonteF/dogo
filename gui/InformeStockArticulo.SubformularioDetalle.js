var list = new Array;

function removerLinea(id) {

    $("#formRow_" + id).remove();
    const index = list.indexOf(parseInt(id));
    if (index > -1) {
        list.splice(index, 1);
    }

}

/*$(function () {
    $("#fk_articulo").autocomplete({
        source: "Movimiento.AjaxDetalle.php",
        minLength: 1,
        select: function (event, ui) {
            var linea = '<td>';
            linea += '<input id="idArt" type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
            linea += ui.item.label + '</td>';
            linea += '<td style="text-align: center;">';
            linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
            linea += '</td>';

            $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
            list.push(parseInt(ui.item.id));
            this.blur();           
        }
    });
});*/


$(function () {
    $("#fk_articulo").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "Movimiento.AjaxDetalle.php",
                type: "POST",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term // El término de búsqueda del usuario
                },
                success: function(data) {
                    
                    // Verificar si la respuesta es un string JSON (debe ser analizado)
                    if (typeof data === "string") {
                        try {
                            data = JSON.parse(data); // Intentar analizar la respuesta como JSON
                        } catch (e) {
                            response([]); // Si hay un error en el parseo, no hay datos
                            return;
                        }
                    }
                    
                    // Ahora verificamos si la respuesta es un array
                    if (Array.isArray(data) && data.length > 0) {
                        // Mapear datos para agregar 'value' si no está presente
                        var mappedData = data.map(function(item) {
                            return {
                                id: item.id,  
                                value: item.label, 
                                label: item.label,  
                                stock: item.stock,
                                zona: item.zona,
                                estanteria: item.estanteria,
                                estante: item.estante,
                                posicion: item.posicion,
                                unidad: item.unidad
                            };
                        });

                        response(mappedData);  // Pasar los datos mapeados al autocompletado
                    } else {
                        response([]);  // Si no hay resultados, pasamos un array vacío
                    }
                },
                error: function(xhr, status, error) {
                    response([]); // En caso de error, mostramos un array vacío
                }
            });
        },
        minLength: 1, // Mínimo de caracteres para comenzar a mostrar sugerencias
        response: function(event, ui) {
            if (ui.content && ui.content.length === 1) {
    
                var input = document.getElementById("fk_articulo");

                new Promise(function(resolve, reject) {
                    resolve();
                }).then(function() {
                    // Simulamos la tecla flecha abajo y luego Enter
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));  // Tecla de flecha abajo
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));  // Tecla de Enter
                });
            }
        },
        select: function (event, ui) {
            var linea = '<td>';
            linea += '<input id="idArt" type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
            linea += ui.item.label + '</td>';
            linea += '<td style="text-align: center;">';
            linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
            linea += '</td>';

            $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
            list.push(parseInt(ui.item.id));
            this.blur();           
        }
    });
});

$(function () {
    $("#fk_articulo_stock").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "Movimiento.AjaxDetalle.php",
                type: "POST",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term // El término de búsqueda del usuario
                },
                success: function(data) {
                    
                    // Verificar si la respuesta es un string JSON (debe ser analizado)
                    if (typeof data === "string") {
                        try {
                            data = JSON.parse(data); // Intentar analizar la respuesta como JSON
                        } catch (e) {
                            response([]); // Si hay un error en el parseo, no hay datos
                            return;
                        }
                    }
                    
                    // Ahora verificamos si la respuesta es un array
                    if (Array.isArray(data) && data.length > 0) {
                        // Mapear datos para agregar 'value' si no está presente
                        var mappedData = data.map(function(item) {
                            return {
                                id: item.id,  
                                value: item.label, 
                                label: item.label,  
                                stock: item.stock,
                                zona: item.zona,
                                estanteria: item.estanteria,
                                estante: item.estante,
                                posicion: item.posicion,
                                unidad: item.unidad
                            };
                        });

                        response(mappedData);  // Pasar los datos mapeados al autocompletado
                    } else {
                        response([]);  // Si no hay resultados, pasamos un array vacío
                    }
                },
                error: function(xhr, status, error) {
                    response([]); // En caso de error, mostramos un array vacío
                }
            });
        },
        minLength: 1, // Mínimo de caracteres para comenzar a mostrar sugerencias
        response: function(event, ui) {
            if (ui.content && ui.content.length === 1) {
    
                var input = document.getElementById("fk_articulo");

                new Promise(function(resolve, reject) {
                    resolve();
                }).then(function() {
                    // Simulamos la tecla flecha abajo y luego Enter
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));  // Tecla de flecha abajo
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));  // Tecla de Enter
                });
            }
        },
        select: function (event, ui) {
            var linea = '<td>';
            linea += '<input id="idArt" type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
            linea += ui.item.label + '</td>';
            linea += '<td style="text-align: center;">';
            linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
            linea += '</td>';

            $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
            list.push(parseInt(ui.item.id));
            this.blur();           
        }
    });
});