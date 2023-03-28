$(function () {
    $("#fk_destino").autocomplete({
        source: "MovimientoSalida.FiltroDestinos.php",
        minLength: 1
    });
});

$(function () {
    $("#fk_solicitante").autocomplete({
        source: "MovimientoSalida.FiltroDestinos.php",
        minLength: 1
    });
});