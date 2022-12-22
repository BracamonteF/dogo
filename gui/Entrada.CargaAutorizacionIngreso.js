function cargaAutorizacionIngreso() {

    var anio = $("#fecha_movimiento").val().substring(6);

    if (!anio) {
        return null;
    }

    $.ajax({
        method: "POST",
        url: "Entrada.CargaAutorizacionIngreso.php",
        data: {'anio' : anio},
    }).done(function (result) {
        $("#autorizacion_ingreso_hidden").val(result);
        $("#autorizacion_ingreso").text(result);
    })
        .fail(function () {
            alert("error");
        });
}

$("#fecha_movimiento").on('change', function () {
    alert("CDAMBIO");
    cargaAutorizacionIngreso();
});

$(document).ready(function () {
    cargaAutorizacionIngreso();
});




