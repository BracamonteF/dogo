var list = new Array;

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
    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    $('#cantidad_' + id).val(cantidadFloat);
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
    var cantidadFloat = $('#cantidad_' + id).val()?.replaceAll(',', '.');
    $('#cantidad_' + id).val(cantidadFloat);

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

function agregarLinea(ui) {
    var linea = '<td>';
    linea += '<input type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
    linea += ui.item.label + '</td>';
    linea += '<td><input required type="number" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onfocusout="modificaCantidad(' + ui.item.id + ')"; /></td>';
    linea += '<td><select name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" class="form-control" aria-describedby="proveedorHelp" onchange="modificaCantidad(' + ui.item.id + ')";>';
    ui.item.precio.forEach(function (precio) {
        linea += '<option value="' + precio.precio_unitario + '" >' + precio.precio_unitario + '</option>';
    });
    linea += '</select></td>';
    linea += '<td><input type="number" class="form-control" id="stock_' + ui.item.id + '" value="' + ui.item.stock + '" readonly /></td>';
    linea += '<td><input type="number" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
    linea += '<td style="text-align: center;">';
    linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
    linea += '</td>';

    $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
    $("#btnSubmit").remove();
    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe cargar por lo menos un artículo</span>');
    $("#cantidad_" + ui.item.id).focus();

    var errorVacio = document.getElementById("error_vacio");
    errorVacio.style.display = "none";
    list.push(parseInt(ui.item.id));

}

$(document).ready(function () {
    var id = $('#id').val();
    if (id) {
        $.ajax({
            type: 'POST',
            url: 'MovimientoSalida.AjaxDetalleEditar.php',
            data: { id: id },
            dataType: 'json',
            success: function (data) {
                $.each(data.data, function (idx, obj) {
                    var linea = '<td>' + obj.descripcion + '</td>';
                    linea += '<input type="hidden" name="fk_articulo[' + obj.idArticulo + ']" value="' + obj.idArticulo + '" />';
                    linea += '<td><input required type="number" class="form-control" name="cantidad[' + obj.idArticulo + ']" value="' + obj.cantidad + '" id="cantidad_' + obj.idArticulo + '" onkeyup="modificaCantidadEditar(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td><select name="preciounitario[' + obj.idArticulo + ']" id="preciounitario_' + obj.idArticulo + '" class="form-control" aria-describedby="proveedorHelp" onchange="modificaCantidad(' + obj.idArticulo + ')";>';
                    var i = 0;
                    obj.precio.forEach(function (precio) {
                        linea += '<option value="' + precio.precio_unitario + '" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getArticulos_movimiento()['+i+']->getPrecio_unitario() == '+precio.precio_unitario+')) echo "selected"; ?>>' + precio.precio_unitario + '</option>';
                        i++;
                    });
                    linea += '</select></td>';
                    linea += '<td><input type="number" class="form-control" id="stock_' + obj.idArticulo + '" value="' + obj.stock + '" readonly /></td>';
                    linea += '<td><input type="number" class="form-control" value="' + obj.cantidad * obj.precio_unitario + '" id="total_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<td><input type="hidden" class="form-control" id="stock_real_' + obj.idArticulo + '" value="' + (obj.stock * 1 + obj.cantidad * 1) + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<a href="#" onclick=removerLinea(' + obj.idArticulo + ',' + obj.idMovimiento + ',' + obj.distrito + ',' + obj.cantidad + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.idArticulo + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
                    $("#tFoot").append('<span class="text-danger" id="error_stock" name="error_stock" style="display: none;">No hay suficiente stock de algún artículo</span>');
                    $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe cargar por lo menos un artículo</span>');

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
    var fecha = $('#fecha_movimiento').val();
    $("#fk_articulo").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "MovimientoSalida.AjaxDetalle.php",
                dataType: "json",
                data: {
                    term: request.term,
                    fecha: fecha
                },
                success: function (data) {
                    response(data);
                }
            });
        },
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
            agregarLinea(ui);
        }
    });
});