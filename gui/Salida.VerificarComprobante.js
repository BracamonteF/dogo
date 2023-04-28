function verificaDatosComprobante() {

    var fecha = new Date($("#fecha_movimiento").val());
    var anio = fecha.getFullYear();
    var var_fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
    var tipo_comprobante = $("#fk_tipo_comprobante option:selected").text();
    var var_numero_comprobante = $("#numero_comprobante").val();

    if(tipo_comprobante === "Movimiento de Bienes"){
        
        $("#fk_tipo_comprobante_asociado").val('Pedido de Elementos');
    }
    switch (tipo_comprobante) {
        case "Movimiento de Bienes":
            $("#fk_tipo_comprobante_asociado").val('Pedido de Elementos');
            break;
        case "Orden de Trabajo":
            $("#fk_tipo_comprobante_asociado").val("Vale");
            break;
        case "Vale de Combustible":
            $("#fk_tipo_comprobante_asociado").val("Orden de Compra");
            break;
        case "Vale GasOil":
            $("#fk_tipo_comprobante_asociado").val("Orden de Compra");
            break;
        case "Vale Nafta":
            $("#fk_tipo_comprobante_asociado").val("Orden de Compra");
            break;
    }

    if (!anio || !var_fk_tipo_comprobante || (var_numero_comprobante === '')) {
        $("#tablaArticulos").hide();
        return null;
    }

    var datosForm = {
        anio: anio,
        fk_tipo_comprobante: var_fk_tipo_comprobante,
        numero_comprobante: var_numero_comprobante
    };

    $.ajax({
        method: "POST",
        url: "Salida.VerificaComprobante.php",
        data: datosForm
    }).done(function (result) {
        console.log(result);
        $("#tablaArticulos").hide();
        $('#error_comprobante').show();
        if (result == "NoEncontrado") {
            alert("ENTRANDO");
            $("#tablaArticulos").show();
            // $("#fk_articulo").focus();
            $('#error_comprobante').hide();
        }
        if (result == "Excepcion") {
            alert("Error: Ocurrio un error al comprobar el número de comprobante.");
        }
    })
        .fail(function () {
            alert("error");
        });
}

