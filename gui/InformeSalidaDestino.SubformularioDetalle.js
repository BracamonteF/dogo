var list = new Array;

function removerLinea(id) {

    $("#formRow_" + id).remove();
    const index = list.indexOf(parseInt(id));
    if (index > -1) {
        list.splice(index, 1);
    }

}

$(function () {
    $("#fk_destinos").autocomplete({
        source: "InformeSalidaDestinos.FiltroDestinos.php",
        minLength: 1,
        select: function (event, ui) {
            var linea = '<td>';
            linea += '<input id="idArt" type="hidden" name="fk_destinos[' + ui.item.id + ']" value="' + ui.item.id + '" />';
            linea += ui.item.label + '</td>';
            linea += '<td style="text-align: center;">';
            linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
            linea += '</td>';

            $("#tBodySD").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
            list.push(parseInt(ui.item.id));
            this.blur();           
        }
    });
});