function verificaDatosComprobante() {

    var var_fk_proveedor = $("#combobox").val();
    var var_fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
    var var_numero_comprobante = $("#numero_comprobante").val();

    if(!var_fk_proveedor || !var_fk_tipo_comprobante || (var_numero_comprobante === '')) return null;
    
    var datosForm = {
        fk_proveedor: var_fk_proveedor,
        fk_tipo_comprobante: var_fk_tipo_comprobante,
        numero_comprobante: var_numero_comprobante 
    };
    

    $.ajax({
            method: "POST",
            url: "Entrada.VerificaComprobante.php",
            data: datosForm
        // @VictorHValentin @todo 29/11/2022 Tratar también resultado de tipo excepcion.
        }).done(function(result) {
            $("#tablaArticulos").hide();
            if (result == "Encontrado") {
                $("#tablaArticulos").show();
            }
            if (result == "Excepcion") {
                alert("Error: Ocurrio un error al comprobar el número de comprobante.");
            }
        })
        .fail(function() {
            alert("error");
        });
}

