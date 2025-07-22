var list = new Array;

function listaVacia(){
    return (list.length === 0);
}

function modificaCantidad(id) {
    verificaStockFila(id);
    verificaStockTodos();
    calculaTotal(id);
}

function modificaCantidadEditar(id) {
    verificaStockFilaModificar(id);
    verificaStockTodosModifcar();
    calculaTotal(id);
}

function verificaStockFilaModificar(id) {

    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    alert($('#cantidad_' + id).val());
    $('#cantidad_' + id).val(cantidadFloat);
    var cantidadStock = $('#stock_real_' + id).val();
    console.log(cantidadStock);
    $('#stock_' + id).removeClass('is-invalid');
    $('#cantidad_' + id).removeClass('is-invalid');
    if (cantidadFloat * 1 > cantidadStock * 1) {
        $('#stock_' + id).addClass('is-invalid');
        $('#cantidad_' + id).addClass('is-invalid');
    }
}

function verificaStockTodosModifcar() {
    var submitBtn = document.getElementById("guardar");
    var errorStocks = document.getElementById("error_stock");

    errorStocks.style.display = "none";
    submitBtn.disabled = false;

    list.forEach(element => {
        if ($("#stock_real_" + element).val() * 1 < $('#cantidad_' + element).val() * 1) {
            submitBtn.disabled = true;
            errorStocks.style.display = "inline";
        }
    });
}


function verificaStockFila(id) {
    var cantidadFloat = $('#cantidad_' + id).val();//?.replaceAll(',', '.');
    //$('#cantidad_' + id).val(cantidadFloat);
    var cantidadStock = $('#stock_' + id).val();

    $('#stock_' + id).removeClass('is-invalid');
    $('#cantidad_' + id).removeClass('is-invalid');
    if (cantidadFloat * 1 > cantidadStock * 1) {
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
        if ($("#stock_" + element).val() * 1 < $('#cantidad_' + element).val() * 1) {
            submitBtn.disabled = true;
            errorStocks.style.display = "inline";
        }
    });
}

function verificarVacío() {
    var submitBtn = document.getElementById("guardar");
    var errorVacio = document.getElementById("error_vacio");
    if (list.length === 0) {
        submitBtn.disabled = true;
        errorVacio.style.display = "inline";
    }
}

function calculaTotal(id) {
    var cantidadFloat = $('#cantidad_' + id).val()//?.replaceAll(',', '.');
    //$('#cantidad_' + id).val(cantidadFloat);

    var precioUnitarioFloat = $('#preciounitario_' + id).val()?.replaceAll(',', '.');
    $('#preciounitario_' + id).val(precioUnitarioFloat);

    $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));

    var totalComprobante = 0;
    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
    $("#totalComp").val(totalComprobante);

}

function removerLineaEditar(id, movimiento, distrito, stock) {
    $.ajax({
        type: 'POST',
        url: 'Movimiento.AjaxDetalleEliminarArticulo.php',
        data: { id: id, movimiento: movimiento, distrito: distrito, stock: stock },
        dataType: 'json',
        success: function (data) {
            if (data['data']['eliminado'] == "eliminado") {

                $("#formRow_" + data['data']['id']).remove();
                const index = list.indexOf(parseInt(data['data']['id']));
                if (index > -1) {
                    list.splice(index, 1);
                }

                totalComprobante = 0;
                list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
                $("#totalComp").val(totalComprobante);


            } else if (data['data']['eliminado'] == "sin stock") {
                alert("NO HAY STOCK SUFICIENTE PARA DESCONTAR");
            }

        }
    });
    verificarVacío();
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

    var linea = '<td>';
    linea += '<input class="no-imprimir" type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
    linea += ui.item.label + '</td>';
    //COMPRUEBA SI ES GASOIL O NAFTA Y EVITA LOS CAMPOS DE UBICACION PORQUE ESOS PRODUCTS NO VAN EN ESTANTERIAS
    if (ui.item.label != "256.1 - GASOIL - Sin Marca - Sin Modelo" && ui.item.label != "256.12 - NAFTA SUPER - Sin Marca - Sin Modelo") {
        linea += '<td><input type="text" class="form-control" name="ubicacion[' + ui.item.id + ']" value="';
        if (ui.item.zona != "") {
            linea += ui.item.zona + ' - ';
        }
        if (ui.item.estanteria != "") {
            linea += ui.item.estanteria + ' - ';
        }
        if (ui.item.estante != "") {
            linea += ui.item.estante + ' - ';
        }
        if (ui.item.posicion != "") {
            linea += ui.item.posicion;
        }
        linea += '" id="ubicacion_' + ui.item.id + '" readonly/></td>';
    } else {
        linea += '<td><input type="hidden" class="form-control" name="ubicacion[' + ui.item.id + ']" id="ubicacion_' + ui.item.id + '" readonly/></td>';
    }
    linea += '<td><div class="input-container"><input required type="number" step="0.01" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onkeyup="modificaCantidad(' + ui.item.id + ')" /><p>(' + ui.item.unidad + ')</p></div></td>';
    //linea += '<td><input required type="number" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onfocusout="modificaCantidad(' + ui.item.id + ')"; /></td>';
    linea += '<td class="no-imprimir" ><select name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" class="form-control" aria-describedby="proveedorHelp" onchange="modificaCantidad(' + ui.item.id + ')";>';
    if (ui.item.precio != null) {
        ui.item.precio.forEach(function (precio) {
            linea += '<option value="' + precio.precio_unitario + '" >$ ' + precio.precio_unitario + ' | ' + precio.fecha_movimiento + '</option>';
        });
    }
    linea += '</select></td>';
    linea += '<td><input type="number" class="form-control" id="stock_' + ui.item.id + '" value="' + ui.item.stock + '" readonly /></td>';
    linea += '<td class="no-imprimir" ><input type="number" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
    linea += '<td class="no-imprimir" style="text-align: center;">';
    linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
    linea += '</td>';

    $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
    $("#btnSubmit").remove();
    $("#tFoot").append('<tr class="no-imprimir" id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /> <input id="imprimir" name="imprimir" type="button" class="btn btn-lg btn-success" value="Imprimir Ubicaciones" onclick="imprimirUbicaciones()"/> <a href="https://www.google.com/search?q=unit+converter"><input id="conversor" name="conversor" type="button"  class="btn btn-lg btn-success" value="Conversor de Unidades" /></a></td></tr>');
    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe cargar por lo menos un artículo</span>');
    $("#ubicacion_" + ui.item.id).focus();

    var errorVacio = document.getElementById("error_vacio");
    errorVacio.style.display = "none";
    list.push(parseInt(ui.item.id));

}

function verificarFecha(fecha = null) {
    var id = $('#id').val();
    var fech = $('#fecha_movimiento').val();

    if (id) {
        $.ajax({
            type: 'POST',
            url: 'MovimientoSalida.AjaxDetalleEditar.php',
            data: {
                id: id,
                fech: fech
            },
            dataType: 'json',
            success: function (data) {

                $.each(data.data, function (idx, obj) {
                    if (fecha != null) {

                        $("#formRow_" + obj.idArticulo).remove();
                        const index = list.indexOf(parseInt(obj.idArticulo));
                        if (index > -1) {
                            list.splice(index, 1);
                        }

                    }

                    var linea = '<td>' + obj.descripcion + '</td>';
                    linea += '<input type="hidden" name="fk_articulo[' + obj.idArticulo + ']" value="' + obj.idArticulo + '" />';
                    linea += '<td><input type="text" class="form-control" name="ubicacion[' + obj.idArticulo + ']" value="';
                    if (obj.zona != "z") {
                        linea += obj.zona + ' - ';
                    }
                    if (obj.estanteria != undefined) {
                        linea += obj.estanteria + ' - ';
                    }
                    if (obj.estante != undefined) {
                        linea += obj.estante + ' - ';
                    }
                    if (obj.posicion != undefined) {
                        linea += obj.posicion;
                    }
                    linea += '" id="ubicacion_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<td><div class="input-container"><input required type="number" step="any" class="form-control" value="' + obj.cantidad + '" name="cantidad[' + obj.idArticulo + ']" id="cantidad_' + obj.idArticulo + '" onkeyup="modificaCantidadEditar(' + obj.idArticulo + ')" /><p>(' + obj.unidad + ')</p></div></td>';
                    //linea += '<td><input required type="number" class="form-control" name="cantidad[' + obj.idArticulo + ']" value="' + obj.cantidad + '" id="cantidad_' + obj.idArticulo + '" onkeyup="modificaCantidadEditar(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td class="no-imprimir"><select name="preciounitario[' + obj.idArticulo + ']" id="preciounitario_' + obj.idArticulo + '" class="form-control" aria-describedby="proveedorHelp" onchange="modificaCantidadEditar(' + obj.idArticulo + ')";>';
                    // alert(obj.precio);
                    if (obj.precio != undefined) {//if (Array.isArray(obj.precio)) {
                        //var i = 0;
                        obj.precio.forEach(function (precio) {
                            selected = (precio.precio_unitario == obj.precio_real) ? "selected" : "";
                            linea += '<option value="' + precio.precio_unitario + '" ' + selected + '>$ ' + precio.precio_unitario + ' | ' + precio.fecha_movimiento + '</option>';
                            //i++;
                        });
                    } else {
                        selected = (precio.precio_unitario == obj.precio_real) ? "selected" : "";
                        linea += '<option value="' + precio.precio_unitario + '" ' + selected + '>' + precio.precio_unitario + '</option>';
                    }
                    linea += '</select></td>';
                    linea += '<td><input type="number" class="form-control" id="stock_' + obj.idArticulo + '" value="' + obj.stock + '" readonly /></td>';
                    linea += '<td class="no-imprimir"><input type="number" class="form-control" value="' + obj.cantidad * obj.precio_real + '" id="total_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<input type="hidden" class="form-control" id="stock_real_' + obj.idArticulo + '" value="' + (obj.stock * 1 + obj.cantidad * 1) + '" readonly />';
                    linea += '<td class="no-imprimir" style="text-align: center;">';
                    linea += '<a href="#" onclick=removerLinea(' + obj.idArticulo + ',' + obj.idMovimiento + ',' + obj.distrito + ',' + obj.cantidad + ');> <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.idArticulo + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr class="no-imprimir" id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /> <a href="Entrada.Todo.php"><input id="cancelar" name="cancelar" type="button"  class="btn btn-lg btn-outline-danger" value="Cancelar" /></a> <a href="https://www.google.com/search?q=unit+converter"><input id="conversor" name="conversor" type="button"  class="btn btn-lg btn-success" value="Conversor de Unidades" /></a></td></tr>');
                    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
                    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe cargar por lo menos un artículo</span>');

                    var errorVacio = document.getElementById("error_vacio");
                    errorVacio.style.display = "none";
                    list.push(parseInt(obj.idArticulo));
                    modificaCantidadEditar(obj.idArticulo);
                });
                if (fecha != null) {
                    totalComprobante = 0;
                    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
                    $("#totalComp").val(totalComprobante);
                }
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

}


$(document).ready(function () {
    verificarFecha();
});

$(function () {
    $("#fk_articulo").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "MovimientoSalida.AjaxDetalle.php",
                type: "post",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term, // El término de búsqueda del usuario
                    fecha: $('#fecha_movimiento').val()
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
                                unidad: item.unidad,
                                precio: item.precio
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

