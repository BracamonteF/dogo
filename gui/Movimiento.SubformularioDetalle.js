var list = new Array;

function calculaTotal(id) {

    var cantidadFloat = $('#cantidad_' + id).val().replaceAll(',', '.');
    $('#cantidad_' + id).val(cantidadFloat);

    var precioUnitarioFloat = $('#preciounitario_' + id).val().replaceAll(',', '.');
    $('#preciounitario_' + id).val(precioUnitarioFloat);

    $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));

    var totalComprobante = 0;
    list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
    $("#totalComp").val(totalComprobante);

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
                    linea += '<td><input required type="numeric" class="form-control" name="cantidad[' + obj.id + ']" value="' + obj.cantidad + '" id="cantidad_' + obj.id + '" readonly onkeyup="calculaTotal()"; /></td>';
                    linea += '<td><input required type="numeric" class="form-control" name="preciounitario[' + obj.id + ']" value="' + obj.precio_unitario + '" id="preciounitario_' + obj.id + '" readonly onkeyup="calculaTotal()"; /></td>';
                    linea += '<td><input type="numeric" class="form-control" value="' + obj.cantidad * obj.precio_unitario + '" id="total_' + obj.id + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<a href="#" onclick=removerLinea(' + obj.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + obj.id + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');

                    list.push(parseInt(obj.id));

                });

            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                alert("some error");
            }
        })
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
            $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');

            $("#cantidad_" + ui.item.id).focus();

            list.push(parseInt(ui.item.id));

        }
    });
});