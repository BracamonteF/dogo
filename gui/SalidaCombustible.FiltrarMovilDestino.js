$(function () {
    $("#fk_destino").autocomplete({
        source: "SalidaCombustible.FiltrarMovilDestino.php",
        minLength: 1
    });
});