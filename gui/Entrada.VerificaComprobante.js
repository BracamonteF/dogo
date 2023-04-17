function verificaDatosComprobante() {

    var var_fk_proveedor = $("#combobox").val();
    var var_fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
    var var_numero_comprobante = $("#numero_comprobante").val();

    if(!var_fk_proveedor || !var_fk_tipo_comprobante || (var_numero_comprobante === '')) {
        $("#tablaArticulos").hide();
        return null; 
    }    
    
    var datosForm = {
        fk_proveedor: var_fk_proveedor,
        fk_tipo_comprobante: var_fk_tipo_comprobante,
        numero_comprobante: var_numero_comprobante 
    };

    $.ajax({
            method: "POST",
            url: "Entrada.VerificaComprobante.php",
            data: datosForm
        }).done(function(result) {
            $("#tablaArticulos").hide();
            $('#error_comprobante').show();

            if (result == "NoEncontrado") {
                $("#tablaArticulos").show();
                $('#error_comprobante').hide();

            }
            if (result == "Excepcion") {
                alert("Error: Ocurrio un error al comprobar el número de comprobante.");
            }
        })
        .fail(function() {
            alert("error");
        });
}

