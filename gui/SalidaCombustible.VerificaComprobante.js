function verificaDatosComprobante() {

    var var_fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
    var var_numero_comprobante = $("#numero_comprobante").val();

    if (!var_fk_tipo_comprobante || (var_numero_comprobante === '')) {
        $("#btnConfirmar").hide();
        return null;
    }

    var datosForm = {
        fk_tipo_comprobante: var_fk_tipo_comprobante,
        numero_comprobante: var_numero_comprobante
    };


    $.ajax({
        method: "POST",
        url: "SalidaCombustible.VerificaComprobante.php",
        data: datosForm
    }).done(function (result) {
        $("#btnConfirmar").hide();

        if (result == "NoEncontrado") {
            $("#btnConfirmar").show();
        }
        if (result == "Excepcion") {
            alert("Error: Ocurrio un error al comprobar el número de comprobante.");
        }
    })
        .fail(function () {
            alert("error");
        });
}

