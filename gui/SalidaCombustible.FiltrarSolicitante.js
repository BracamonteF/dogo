$(function () {
    $("#fk_solicitante").autocomplete({
        source: "SalidaCombustible.FiltrarSolicitante.php",
        minLength: 1
    });
});