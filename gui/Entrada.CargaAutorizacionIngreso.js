function cargaAutorizacionIngreso() {

        var anio = $("#fecha_movimiento").val().substring(0, 4);

    if (!anio) {
        return null;
    }


    $.ajax({
        method: "POST",
        url: "Entrada.CargaAutorizacionIngreso.php",
        data: { 'anio': anio },
    }).done(function (result) {
        $("#autorizacion_ingreso_hidden").val(result);
        $("#autorizacion_ingreso").text(result);
    })
        .fail(function () {
            alert("error");
        });
}



$('#fecha_movimiento').on('change', function() {
    alert("AAAA");
    cargaAutorizacionIngreso();
});

$('#fecha_movimiento').on('keypress', (function (e) {
    $(this).off('change blur');
    alert("BBB");
    $(this).on('blur', function () {
        cargaAutorizacionIngreso();
    });

    if (e.keyCode === 13) {
        cargaAutorizacionIngreso();
    }
}));

$(document).ready(function () {
    cargaAutorizacionIngreso();
});






