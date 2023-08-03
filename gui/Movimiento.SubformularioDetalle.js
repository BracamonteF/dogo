var list = new Array;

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

function agregarLinea(ui) {
    let ocultarubicacion = (ui.item.zona != "" || ui.item.estanteria != "" || ui.item.estante != "" || ui.item.posicion != "");
    let readonlyStr = ocultarubicacion ? "readonly" : "";
    var linea = '<td>';
    linea += '<input type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
    linea += ui.item.label + '</td>';
    if (ui.item.zona != undefined) {
        linea += '<td><input type="text" class="form-control" name="zona[' + ui.item.id + ']" id="zona_' + ui.item.id + '" value="' + ui.item.zona + '" ' + readonlyStr + '/></td>';
    } else {
        linea += '<td><input type="text" class="form-control" name="zona[' + ui.item.id + ']" id="zona_' + ui.item.id + '" ' + readonlyStr + '/></td>';
    }
    if (ui.item.estanteria != undefined) {
        linea += '<td><input type="text" class="form-control" name="estanteria[' + ui.item.id + ']" id="estanteria_' + ui.item.id + '" value="' + ui.item.estanteria + '" ' + readonlyStr + '/></td>';
    } else {
        linea += '<td><input type="text" class="form-control" name="estanteria[' + ui.item.id + ']" id="estanteria_' + ui.item.id + '" ' + readonlyStr + '/></td>';
    }
    if (ui.item.estante != undefined) {
        linea += '<td><input type="text" class="form-control" name="estante[' + ui.item.id + ']" id="estante_' + ui.item.id + '" value="' + ui.item.estante + '" ' + readonlyStr + '/></td>';
    } else {
        linea += '<td><input type="text" class="form-control" name="estante[' + ui.item.id + ']" id="estante_' + ui.item.id + '" ' + readonlyStr + '/></td>';
    }
    if (ui.item.posicion != undefined) {
        linea += '<td><input type="text" class="form-control" name="posicion[' + ui.item.id + ']" id="posicion_' + ui.item.id + '" value="' + ui.item.posicion + '" ' + readonlyStr + '/></td>';
    } else {
        linea += '<td><input type="text" class="form-control" name="posicion[' + ui.item.id + ']" id="posicion_' + ui.item.id + '" ' + readonlyStr + '/></td>';
    }
    linea += '<td><input required type="number" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
    linea += '<td><input required type="number" class="form-control" name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
    linea += '<td><input type="number" class="form-control" id="stock_' + ui.item.id + '" value="' + ui.item.stock + '" readonly /></td>';
    linea += '<td><input type="number" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
    linea += '<td style="text-align: center;">';
    linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
    linea += '</td>';

    $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
    $("#btnSubmit").remove();
    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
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
                    let ocultarubicacion = (obj.zona != "" || obj.estanteria != "" || obj.estante != "" || obj.posicion != "");
                    let readonlyStr = ocultarubicacion ? "readonly" : "";

                    var linea = '<td>' + obj.descripcion + '</td>';
                    linea += '<input type="hidden" name="fk_articulo[' + obj.idArticulo + ']" value="' + obj.idArticulo + '" />';
                    linea += '<input type="hidden" id="cantidad_original_' + obj.idArticulo + '" value="' + obj.cantidad + '" />';
                    linea += '<td><input type="text" class="form-control" name="zona[' + obj.idArticulo + ']" value="' + obj.zona + '" id="zona_' + obj.idArticulo + '" ' + readonlyStr + '/></td>';
                    linea += '<td><input type="text" class="form-control" name="estanteria[' + obj.idArticulo + ']" value="' + obj.estanteria + '" id="estanteria_' + obj.idArticulo + '" ' + readonlyStr + '/></td>';
                    linea += '<td><input type="text" class="form-control" name="estante[' + obj.idArticulo + ']" value="' + obj.estante + '" id="estante_' + obj.idArticulo + '" ' + readonlyStr + '/></td>';
                    linea += '<td><input type="text" class="form-control" name="posicion[' + obj.idArticulo + ']" value="' + obj.posicion + '" id="posicion_' + obj.idArticulo + '" ' + readonlyStr + '/></td>';
                    linea += '<td><input required type="number" class="form-control" name="cantidad[' + obj.idArticulo + ']" value="' + obj.cantidad + '" id="cantidad_' + obj.idArticulo + '" onfocusout="modificaCantidad(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td><input required type="number" class="form-control" name="preciounitario[' + obj.idArticulo + ']" value="' + obj.precio_unitario + '" id="preciounitario_' + obj.idArticulo + '" onkeyup="calculaTotal(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td><input type="number" class="form-control" id="stock_' + obj.idArticulo + '" value="' + obj.stock + '" readonly /></td>';
                    linea += '<td><input type="number" class="form-control" value="' + obj.cantidad * obj.precio_unitario + '" id="total_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<button id="eliminar_' + obj.idArticulo + '" class="btn btn-danger" onclick=removerLinea(' + obj.idArticulo + '); ' + desactivar + '> <i class="oi oi-circle-x"> </i></button >';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.idArticulo + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
                    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
                    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe existir por lo menos un artículo</span>');

                    var errorVacio = document.getElementById("error_vacio");
                    errorVacio.style.display = "none";
                    list.push(parseInt(obj.idArticulo));

                });

            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                alert("some error");
            }
        });
    }
});


$(function () {
    $("#fk_articulo").autocomplete({
        source: "Movimiento.AjaxDetalle.php",
        minLength: 1,
        response: function (event, ui) {

            var input = document.getElementById("fk_articulo");
            new Promise(function (resolve, reject) {
                if (ui.content.length === 1) {
                    resolve();
                }
            }).then(function (valor) {
                input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));
                input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));
            })
        },
        select: function (event, ui) {

            agregarLinea(ui)

        }
    });
});