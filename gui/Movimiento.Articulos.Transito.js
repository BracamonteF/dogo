var list = new Array;

function listaVacia() {
    return (list.length === 0);
}

function calculaTotal(id) {

    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    $('#cantidad_' + id).val(cantidadFloat);

    var precioUnitarioFloat = $('#preciounitario_' + id).val()?.replaceAll(',', '.');
    $('#preciounitario_' + id).val(precioUnitarioFloat);

    $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));

    var totalComprobante = 0;
    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
    $("#totalComp").val(totalComprobante);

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

function limpiarLineas() {
    [...list].forEach((idArticulo) => removerLinea(idArticulo));
}

function agregarLinea(ui) {

    let ocultarubicacion = (ui.zona != "" || ui.item.estanteria != "" || ui.item.estante != "" || ui.item.posicion != "") ? true : false;
    var linea = '<td>';
    linea += '<input type="hidden" name="fk_articulo[' + ui.id + ']" value="' + ui.id + '" />';
    linea += ui.label + '</td>';

    //COMPRUEBA SI ES GASOIL O NAFTA Y EVITA LOS CAMPOS DE UBICACION PORQUE ESOS PRODUCTS NO VAN EN ESTANTERIAS
    if (ui.label != "256.1 - GASOIL" && ui.label != "256.12 - NAFTA SUPER") {
        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="zona[' + ui.id + ']" id="zona_' + ui.id + '" value="' + ui.zona + '" readonly/></td>';
        } else {
            linea += '<td><select name="zona[' + ui.id + ']" id="zona_' + ui.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.zona) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let letra = 65; letra <= 74; letra++) {
                let letraActual = String.fromCharCode(letra);
                let selected = (letraActual == ui.zona) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
            }
            linea += '</select></td>';
        }

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="estanteria[' + ui.id + ']" id="estanteria_' + ui.id + '" value="' + ui.estanteria + '" readonly/></td>';
        } else {
            linea += '<td><select name="estanteria[' + ui.id + ']" id="estanteria_' + ui.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.estanteria) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let i = 1; i <= 25; i++) {
                let selected = (i == ui.estanteria) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
            }
            linea += '</select></td>';
        }

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="estante[' + ui.id + ']" id="estante_' + ui.id + '" value="' + ui.estante + '" readonly/></td>';
        } else {
            linea += '<td><select name="estante[' + ui.id + ']" id="estante_' + ui.id + '" class="form-control" aria-describedby="zonaHelp">'
            let selected = ("" == ui.estante) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let letra = 65; letra <= 74; letra++) {
                let letraActual = String.fromCharCode(letra);
                let selected = (letraActual == ui.estante) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + letraActual + '">' + letraActual + '</option>'
            }
            linea += '</select></td>';
        }

        if (ocultarubicacion) {
            linea += '<td><input type="text" class="form-control" name="posicion[' + ui.id + ']" id="posicion_' + ui.id + '" value="' + ui.posicion + '" readonly/></td>';
        } else {
            linea += '<td><select name="posicion[' + ui.id + ']" id="posicion_' + ui.id + '" class="form-control" aria-describedby="zonaHelp" required>'
            let selected = ("" == ui.posicion) ? "selected" : "";
            linea += '<option ' + selected + ' ></option>'
            for (let i = 1; i <= 10; i++) {
                let selected = (i == ui.posicion) ? "selected" : "";
                linea += '<option ' + selected + ' value="' + i + '">' + i + '</option>'
            }
            linea += '</select></td>';
        }
    } else {
        linea += '<td><input type="hidden" class="form-control" name="zona[' + ui.id + ']" id="zona_' + ui.id + '" /></td>';
        linea += '<td><input type="hidden" class="form-control" name="estanteria[' + ui.id + ']" id="estanteria_' + ui.id + '" /></td>';
        linea += '<td><input type="hidden" class="form-control" name="estante[' + ui.id + ']" id="estante_' + ui.id + '" /></td>';
        linea += '<td><input type="hidden" class="form-control" name="posicion[' + ui.id + ']" id="posicion_' + ui.id + '" /></td>';
    }

    linea += '<td><div class="input-container"><input required type="number" class="form-control" name="cantidad[' + ui.id + ']" id="cantidad_' + ui.id + '" value="' + ui.cantidad + '" onchange="calculaTotal(' + ui.id + ')"; readonly/><p>(' + ui.unidad + ')</p></div></td>';
    linea += '<td><input required type="number" class="form-control" name="preciounitario[' + ui.id + ']" id="preciounitario_' + ui.id + '" value="' + ui.preciounitario + '" onchange="calculaTotal(' + ui.id + ')"; readonly/></td>';
    linea += '<td><input type="number" class="form-control" id="stock_' + ui.id + '" value="' + ui.stock + '" readonly /></td>';
    linea += '<td><input type="number" class="form-control" id="total_' + ui.id + '" readonly /></td>';
    linea += '<td style="text-align: center;">';
    linea += '</td>';

    $("#tBody").append('<tr id=formRow_' + ui.id + '>' + linea + '</tr>');
    $("#btnSubmit").remove();
    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /> </td></tr>');

    $("#ubicacion_" + ui.id).focus();

    list.push(parseInt(ui.id));

}

$(document).ready(function () {
    var id = $('#fk_entrada_transito').val();
    cargarArticulos(id);
});


function cargarArticulos(idMovimiento) {
    $.ajax({
        type: 'POST',
        url: 'Movimiento.AjaxArticulo.Transito.php',
        data: {
            id: idMovimiento
        },
        dataType: 'json',
        success: function (data) {

            if (data.error) {
                alert(data.error);
            } else {
                //Obtine el pimer elemento del array con los datos de (Fecha, Deposito, Nº comprobante)
                var deposito = data[0];

                var distrito_origen = deposito["distrito_origen"];
                var descripcion_distrito_origen = deposito["descripcion_distrito_origen"];

                var idMovimientoSalida = deposito["id"];
                //Formateo de Fecha
                var fecha = new Date(Date.UTC(
                    parseInt(deposito["fecha_movimiento"].substring(0, 4)),
                    parseInt(deposito["fecha_movimiento"].substring(5, 7)) - 1,
                    parseInt(deposito["fecha_movimiento"].substring(8, 10))
                ));

                var dia = String(fecha.getUTCDate()).padStart(2, '0');
                var mes = String(fecha.getUTCMonth() + 1).padStart(2, '0');
                var anio = fecha.getUTCFullYear();

                var fechaFormateada = `${dia}/${mes}/${anio}`;

                //Obtiene numero de comprobante de primer elemento 
                var numeroComprobante = deposito["numero_comprobante"];
                var tipoComprobante = deposito["fk_tipo_comprobante"];

                //Carga de datos movimiento en transito 
                //**TIPO DE COMPROBANTE SE ENTIENDE QUE SIEMPRE ES UN MOVIMIENTO DE BIENES**
                $("#id").val(idMovimientoSalida);
                $("#fecha").val(fechaFormateada);
                $("#fecha_movimiento").val(fechaFormateada);
                $("#fk_distrito_origen").val(distrito_origen);
                $("#distrito_origen").val(descripcion_distrito_origen);
                $("#descripcion_deposito").val(deposito["descripcion"]);
                $("#numero").val(numeroComprobante);
                $("#numero_comprobante").val(numeroComprobante);
                $("#fk_tipo_comprobante").val(tipoComprobante);
                $("#tipo_comprobante").prop('selectedIndex', 2);

                //Elimina el primer elemento de datos genericos (Fecha, Deposito, Nº comprobante) del array dejando solo ARTICULOS
                data.shift();

                //Recorre el array de articulos llamando a la funcion que agrega una linea nueva por cada uno de ellos
                data.forEach(function (item) {
                    agregarLinea(item, deposito);
                    calculaTotal(item.id);
                });
            }
        }
    })
}









