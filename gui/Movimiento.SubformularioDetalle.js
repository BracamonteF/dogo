var list = new Array;

function listaVacia(){
    return (list.length === 0);
}

/*function calculaTotal(id) {
    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    console.log('Cantidad (raw):', $('#cantidad_' + id).val());
    console.log('Cantidad (reemplazada):', cantidadFloat);
    $('#cantidad_' + id).val(cantidadFloat);

    var precioUnitarioFloat = $('#preciounitario_' + id).val()?.replaceAll(',', '.');
    console.log('Precio Unitario (raw):', $('#preciounitario_' + id).val());
    console.log('Precio Unitario (reemplazado):', precioUnitarioFloat);
    $('#preciounitario_' + id).val(precioUnitarioFloat);

    $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));

    var totalComprobante = 0;
    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
    $("#totalComp").val(totalComprobante);

}*/

function calculaTotal(id) {
     console.log("Ejecutando calculaTotal para ID:", id); // << este debería aparecer
    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    console.log('Cantidad (raw):', $('#cantidad_' + id).val());
    console.log('Cantidad (reemplazada):', cantidadFloat);
    $('#cantidad_' + id).val(cantidadFloat);

    var precioUnitarioFloat = $('#preciounitario_' + id).val()?.replaceAll(',', '.');
    console.log('Precio Unitario (raw):', $('#preciounitario_' + id).val());
    console.log('Precio Unitario (reemplazado):', precioUnitarioFloat);
    $('#preciounitario_' + id).val(precioUnitarioFloat);

    let total = parseFloat(cantidadFloat * precioUnitarioFloat);
    console.log('Total calculado (sin toFixed):', total);

    let totalFixed = isNaN(total) ? '0.00' : total.toFixed(2);
    console.log('Total calculado (toFixed 2):', totalFixed);

    $('#total_' + id).val(totalFixed);

    var totalComprobante = 0;
    list.forEach(element => {
        let val = parseFloat($("#total_" + element).val());
        console.log(`Total fila ${element}:`, val);
        totalComprobante += isNaN(val) ? 0 : val;
    });

    console.log('Total comprobante (sin toFixed):', totalComprobante);

    $("#totalComp").val(totalComprobante.toFixed(2));
    console.log('Total comprobante (toFixed 2):', totalComprobante.toFixed(2));
}



function modificaCantidad(id) {
    verificaStockFila(id);
    verificaStockTodos();
    calculaTotal(id);
}

function verificaStockFila(id) {
    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    $('#cantidad_' + id).val(cantidadFloat);
    var cantidadStock = $('#stock_' + id).val();
    var cantidadOriginal = $('#cantidad_original_' + id).val();

    $('#stock_' + id).removeClass('is-invalid');
    $('#cantidad_' + id).removeClass('is-invalid');

    if (((cantidadOriginal * 1) - (cantidadFloat * 1)) > cantidadStock * 1) {
        console.log(cantidadFloat + " > " + cantidadStock);
        $('#stock_' + id).addClass('is-invalid');
        $('#cantidad_' + id).addClass('is-invalid');
    }
}

function verificaStockTodos() {
    var submitBtn = document.getElementById("guardar");
    var errorStocks = document.getElementById("error_stock");

    errorStocks.style.display = "none";
    submitBtn.disabled = false;

    list.forEach(element => {
        console.log(element);
        console.log($("#stock_" + element).val());
        if ($("#stock_" + element).val() < ($('#cantidad_original_' + element).val() - $('#cantidad_' + element).val())) {
            submitBtn.disabled = true;
            errorStocks.style.display = "inline";
        }
    });
}

function validarDecimal(id) {

    const input = document.getElementById("preciounitario_" + id);
    const valor = input.value;
    var submitBtn = document.getElementById("guardar");
    var errorPrecioUnitario = document.getElementById("error_precio_unitario");
    errorPrecioUnitario.style.display = "none";
    submitBtn.disabled = false;

    // Rechazar la entrada si contiene letras o más de un punto
    if (!/^\d+(\.\d{0,2})?$/.test(valor)) {
        //input.value = ""; // Limpiar el valor
        submitBtn.disabled = true;
        errorPrecioUnitario.style.display = "inline"

    } else {
        errorPrecioUnitario.style.display = "none";
        submitBtn.disabled = false;
        calculaTotal(id);
    }
}

function verificarVacío() {
    var submitBtn = document.getElementById("guardar");
    var errorVacio = document.getElementById("error_vacio");
    if (list.length === 0) {
        submitBtn.disabled = true;
        errorVacio.style.display = "inline";
    }
}

function removerLinea(id) {

    $("#formRow_" + id).remove();
    const index = list.indexOf(parseInt(id));
    if (index > -1) {
        list.splice(index, 1);
    }

    totalComprobante = 0;
    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
    $("#totalComp").val(totalComprobante);
    verificarVacío();
}

function limpiarLineas(){
    [...list].forEach((idArticulo) => removerLinea(idArticulo));
}

function agregarLinea(ui) {
    let ocultarubicacion = (ui.item.zona != "" || ui.item.estanteria != "" || ui.item.estante != "" || ui.item.posicion != "") ? true : false;
    var linea = '<td>';
    linea += '<input type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
    linea += ui.item.label + '</td>';

    //COMPRUEBA SI ES GASOIL O NAFTA Y EVITA LOS CAMPOS DE UBICACION PORQUE ESOS PRODUCTS NO VAN EN ESTANTERIAS
    if (ui.item.label != "256.1 - GASOIL - Sin Marca - Sin Modelo" && ui.item.label != "256.12 - NAFTA SUPER - Sin Marca - Sin Modelo") {
        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="zona[' + ui.item.id + ']" id="zona_' + ui.item.id + '" value="' + ui.item.zona + '" readonly/></td>';
        } else {
            linea += '<td><select name="zona[' + ui.item.id + ']" id="zona_' + ui.item.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.item.zona) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let letra = 65; letra <= 74; letra++) {
                let letraActual = String.fromCharCode(letra);
                let selected = (letraActual == ui.item.zona) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
            }
            linea += '</select></td>';
        }

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="estanteria[' + ui.item.id + ']" id="estanteria_' + ui.item.id + '" value="' + ui.item.estanteria + '" readonly/></td>';
        } else {
            linea += '<td><select name="estanteria[' + ui.item.id + ']" id="estanteria_' + ui.item.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.item.estanteria) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let i = 1; i <= 25; i++) {
                let selected = (i == ui.item.estanteria) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
            }
            linea += '</select></td>';
        }

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="estante[' + ui.item.id + ']" id="estante_' + ui.item.id + '" value="' + ui.item.estante + '" readonly/></td>';
        } else {
            linea += '<td><select name="estante[' + ui.item.id + ']" id="estante_' + ui.item.id + '" class="form-control" aria-describedby="zonaHelp">'
            let selected = ("" == ui.item.estante) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let letra = 65; letra <= 74; letra++) {
                let letraActual = String.fromCharCode(letra);
                let selected = (letraActual == ui.item.estante) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
            }
            linea += '</select></td>';
        } 

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="posicion[' + ui.item.id + ']" id="posicion_' + ui.item.id + '" value="' + ui.item.posicion + '" readonly/></td>';
        } else {
            linea += '<td><select name="posicion[' + ui.item.id + ']" id="posicion_' + ui.item.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.item.posicion) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let i = 1; i <= 10; i++) {
                let selected = (i == ui.item.posicion) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
            }
            linea += '</select></td>';
        }
    }else{
            linea += '<td><input type="hidden" class="form-control" name="zona[' + ui.item.id + ']" id="zona_' + ui.item.id + '" /></td>';
            linea += '<td><input type="hidden" class="form-control" name="estanteria[' + ui.item.id + ']" id="estanteria_' + ui.item.id + '" /></td>';
            linea += '<td><input type="hidden" class="form-control" name="estante[' + ui.item.id + ']" id="estante_' + ui.item.id + '" /></td>';
            linea += '<td><input type="hidden" class="form-control" name="posicion[' + ui.item.id + ']" id="posicion_' + ui.item.id + '" /></td>';
    }

    linea += '<td><div class="input-container"><input required type="text" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /><p>(' + ui.item.unidad + ')</p></div></td>';
    linea += '<td><input required type="text" class="form-control" name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" onkeyup="validarDecimal(' + ui.item.id + ')";/></td>';
    linea += '<td><input type="text" class="form-control" id="stock_' + ui.item.id + '" value="' + ui.item.stock + '" readonly /></td>';
    linea += '<td><input type="number" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
    linea += '<td style="text-align: center;">';
    linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
    linea += '</td>';

    $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
    $("#btnSubmit").remove();
    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /> <a href="https://www.google.com/search?q=unit+converter"><input id="conversor" name="conversor" type="button"  class="btn btn-lg btn-success" value="Conversor de Unidades" /></a></td></tr>');
    $("#tBody").append('<span class="text-danger" id="error_precio_unitario" name="error_precio_unitario" style="display: none;">El precio unitario es un número invalido</span>');
    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe cargar por lo menos un artículo</span>');

    $("#ubicacion_" + ui.item.id).focus();
    var errorVacio = document.getElementById("error_vacio");
    errorVacio.style.display = "none";
    list.push(parseInt(ui.item.id));

}

$(document).ready(function () {
    var id = $('#id').val();
    if (id) {
        $.ajax({
            type: 'POST',
            url: 'Movimiento.AjaxDetalleEditar.php',
            data: { id: id },
            dataType: 'json',
            success: function (data) {
                $.each(data.data, function (idx, obj) {
                    var desactivar = (obj.stock - obj.cantidad < 0) ? "disabled" : "";
                    let ocultarubicacion = (obj.zona != "" || obj.estanteria != "" || obj.estante != "" || obj.posicion != "") ? true : false;
                    let readonlyStr = ocultarubicacion ? "readonly" : "";

                    var linea = '<td>' + obj.descripcion + '</td>';
                    linea += '<input type="hidden" name="fk_articulo[' + obj.idArticulo + ']" value="' + obj.idArticulo + '" />';
                    linea += '<input type="hidden" id="cantidad_original_' + obj.idArticulo + '" value="' + obj.cantidad + '" />';

                    if (ocultarubicacion) {
                        linea += '<td><input type="text" class="form-control" name="zona[' + obj.idArticulo + ']" id="zona_' + obj.idArticulo + '" value="' + obj.zona + '" readonly/></td>';
                    } else {
                        linea += '<td><select name="zona[' + obj.idArticulo + ']" id="zona_' + obj.idArticulo + '" class="form-control" aria-describedby="zonaHelp" required>'
                        let selected = ("" == obj.zona) ? "selected" : "";
                        linea += '<option ' + selected + ' ></option>'
                        for (let letra = 65; letra <= 74; letra++) {
                            let letraActual = String.fromCharCode(letra);
                            let selected = (letraActual == obj.zona) ? "selected" : "";
                            linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
                        }
                        linea += '</select></td>';
                    }

                    if (ocultarubicacion) {
                        linea += '<td><input type="text" class="form-control" name="estanteria[' + obj.idArticulo + ']" value="' + obj.estanteria + '" id="estanteria_' + obj.idArticulo + '" readonly/></td>';
                    } else {
                        linea += '<td><select name="estanteria[' + obj.idArticulo + ']" id="estanteria_' + obj.idArticulo + '" class="form-control" aria-describedby="zonaHelp" required>'
                        let selected = ("" == obj.estanteria) ? "selected" : "";
                        linea += '<option ' + selected + ' ></option>'
                        for (let i = 1; i <= 25; i++) {
                            let selected = (i == obj.estanteria) ? "selected" : "";
                            linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
                        }
                        linea += '</select></td>';
                    }

                    if (ocultarubicacion) {
                        linea += '<td><input type="text" class="form-control" name="estante[' + obj.idArticulo + ']" id="estante_' + obj.idArticulo + '" value="' + obj.estante + '" readonly/></td>';
                    } else {
                        linea += '<td><select name="estante[' + obj.idArticulo + ']" id="estante_' + obj.idArticulo + '" class="form-control" aria-describedby="zonaHelp">'
                        let selected = ("" == obj.estante) ? "selected" : "";
                        linea += '<option ' + selected + ' ></option>'
                        for (let letra = 65; letra <= 74; letra++) {
                            let letraActual = String.fromCharCode(letra);
                            let selected = (letraActual == obj.estante) ? "selected" : "";
                            linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
                        }
                        linea += '</select></td>';
                    }

                    if (ocultarubicacion) {
                        linea += '<td><input type="text" class="form-control" name="posicion[' + obj.idArticulo + ']" id="posicion_' + obj.idArticulo + '" value="' + obj.posicion + '" readonly/></td>';
                    } else {
                        linea += '<td><select name="posicion[' + obj.idArticulo + ']" id="posicion_' + obj.idArticulo + '" class="form-control" aria-describedby="zonaHelp" required>'
                        let selected = ("" == obj.idArticulo) ? "selected" : "";
                        linea += '<option ' + selected + ' ></option>'
                        for (let i = 1; i <= 10; i++) {
                            let selected = (i == obj.idArticulo) ? "selected" : "";
                            linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
                        }
                        linea += '</select></td>';
                    }
                    linea += '<td><div class="input-container"><input required type="ext" class="form-control" value="' + obj.cantidad + '" name="cantidad[' + obj.idArticulo + ']" id="cantidad_' + obj.idArticulo + '" onfocusout="modificaCantidad(' + obj.idArticulo + ')"; /><p>(' + obj.unidad + ')</p></div></td>';
                    linea += '<td><input required type="text" class="form-control" name="preciounitario[' + obj.idArticulo + ']" value="' + obj.precio_unitario + '" id="preciounitario_' + obj.idArticulo + '" onkeyup="calculaTotal(' + obj.idArticulo + ')"; onchange="validarDecimal(' + obj.idArticulo + ')"/></td>';
                    linea += '<td><input type="text" class="form-control" id="stock_' + obj.idArticulo + '" value="' + obj.stock + '" readonly /></td>';
                    linea += '<td><input type="number" class="form-control" value="' + obj.cantidad * obj.precio_unitario + '" id="total_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<button id="eliminar_' + obj.idArticulo + '" class="btn btn-danger" onclick=removerLinea(' + obj.idArticulo + '); ' + desactivar + '> <i class="oi oi-circle-x"> </i></button >';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.idArticulo + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /> <a href="Entrada.Todo.php"><input id="cancelar" name="cancelar" type="button"  class="btn btn-lg btn-outline-danger" value="Cancelar" /></a> <a href="https://www.google.com/search?q=unit+converter"><input id="conversor" name="conversor" type="button"  class="btn btn-lg btn-success" value="Conversor de Unidades" /></a></td></tr>');
                    $("#tBody").append('<span class="text-danger" id="error_precio_unitario" name="error_precio_unitario" style="display: none;">El precio unitario es un número invalido</span>');
                    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
                    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe existir por lo menos un artículo</span>');

                    var errorVacio = document.getElementById("error_vacio");
                    errorVacio.style.display = "none";
                    list.push(parseInt(obj.idArticulo));

                });

            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                var errorMessage = "Error en la solicitud AJAX:";
                errorMessage += "\nStatus: " + textStatus;
                errorMessage += "\nError: " + errorThrown;
                alert(errorMessage);
                console.log(errorMessage);
            }
        });
    }
});


$(function () {
    $("#fk_articulo").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "Movimiento.AjaxDetalle.php",
                type: "POST",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term // El término de búsqueda del usuario
                },
                success: function (data) {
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
                        var mappedData = data.map(function (item) {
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
                error: function (xhr, status, error) {
                    response([]); // En caso de error, mostramos un array vacío
                }
            });
        },
        minLength: 1, // Mínimo de caracteres para comenzar a mostrar sugerencias
        response: function (event, ui) {
            if (ui.content && ui.content.length === 1) {

                var input = document.getElementById("fk_articulo");

                new Promise(function (resolve, reject) {
                    resolve();
                }).then(function () {
                    // Simulamos la tecla flecha abajo y luego Enter
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));  // Tecla de flecha abajo
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));  // Tecla de Enter
                });
            }
        },
        select: function (event, ui) {
            agregarLinea(ui);  // Llama a la función para agregar la línea con el objeto completo 'ui'
        }
    });
});









