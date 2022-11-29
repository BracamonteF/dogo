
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

$(function() {

    $("#fk_articulo").autocomplete({
        source: "jqas.php",
        minLength: 1,
        select: function(event, ui) {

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
            $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input type="submit" class="btn btn-lg btn-primary" /></td></tr>');

            $("#cantidad_" + ui.item.id).focus();

            list.push(parseInt(ui.item.id));

        }
    });
});

function verificaDatosComprobante() {

    var var_fk_proveedor = $("#combobox").val();
    var var_fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
    var var_numero_comprobante = $("#numero_comprobante").val();

    if(!var_fk_proveedor || !var_fk_tipo_comprobante || (var_numero_comprobante === '')) return null;
    
    var datosForm = {
        fk_proveedor: var_fk_proveedor,
        fk_tipo_comprobante: var_fk_tipo_comprobante,
        numero_comprobante: var_numero_comprobante 
    };
    

    $.ajax({
            method: "POST",
            url: "Entrada.VerificaComprobante.php",
            data: datosForm
        // @VictorHValentin @todo 29/11/2022 Tratar también resultado de tipo excepcion.
        }).done(function(result) {
            $("#tablaArticulos").hide();
            if (result == "OK") {
                $("#tablaArticulos").show();
            }
        })
        .fail(function() {
            alert("error");
        });
}

