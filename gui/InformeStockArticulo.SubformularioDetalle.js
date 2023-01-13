var list = new Array;

function removerLinea(id) {

    $("#formRow_" + id).remove();
    const index = list.indexOf(parseInt(id));
    if (index > -1) {
        list.splice(index, 1);
    }

}

$(function () {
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
           // $("#btnSubmit").remove();
           //$("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input type="submit" class="btn btn-lg btn-primary" value="Guardar" /></td></tr>');
           
            list.push(parseInt(ui.item.id));

        }
    });
});