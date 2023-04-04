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

function verificarVacío() {
    var submitBtn = document.getElementById("guardar");
    var errorVacio = document.getElementById("error_vacio");
    if (list.length === 0) {
        submitBtn.disabled = true;
        errorVacio.style.display = "inline";
    }
}

function removerLineaEditar(id, movimiento, distrito, stock) {
    alert(list.length);
    if (list.length > 1) {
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
    } else {
        var errorVacio = document.getElementById("error_vacio");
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
                    var linea = '<td>' + obj.descripcion + '</td>';
                    linea += '<input type="hidden" name="fk_articulo[' + obj.idArticulo + ']" value="' + obj.idArticulo + '" />';
                    linea += '<td><input required type="numeric" class="form-control" name="cantidad[' + obj.idArticulo + ']" value="' + obj.cantidad + '" id="cantidad_' + obj.idArticulo + '" onkeyup="calculaTotal(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td><input required type="numeric" class="form-control" name="preciounitario[' + obj.idArticulo + ']" value="' + obj.precio_unitario + '" id="preciounitario_' + obj.idArticulo + '" onkeyup="calculaTotal(' + obj.idArticulo + ')"; /></td>';
                    linea += '<td><input type="numeric" class="form-control" value="' + obj.cantidad * obj.precio_unitario + '" id="total_' + obj.idArticulo + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<a href="#" onclick=removerLineaEditar(' + obj.idArticulo + ',' + obj.idMovimiento + ',' + obj.distrito + ',' + obj.cantidad + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.idArticulo + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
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
        select: function (event, ui) {

            var linea = '<td>';
            linea += '<input type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
            linea += ui.item.label + '</td>';
            linea += '<td><input required type="numeric" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
            linea += '<td><input required type="numeric" class="form-control" name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
            linea += '<td><input type="numeric" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
            linea += '<td style="text-align: center;">';
            linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
            linea += '</td>';

            $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
            $("#btnSubmit").remove();
            $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input id="guardar" name="guardar" type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
            $("#tFoot").append('<span class="text-danger" id="error_vacio" name="error_vacio" style="display: none;">Debe existir por lo menos un artículo</span>');

            $("#cantidad_" + ui.item.id).focus();
            var errorVacio = document.getElementById("error_vacio");
            errorVacio.style.display = "none";
            list.push(parseInt(ui.item.id));

        }
    });
});