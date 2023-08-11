$(document).ready(function () {
    cuilValido();
    cuilNoRepetido();
    
    $("#contenedor_cuil").show();
    if ($("#id_objeto").val() != "") {
        $("#contenedor_cuil").hide();
        $('#contenedor_documento').removeClass('form-group col-md-6');
        $('#contenedor_documento').addClass('form-group col-md-12');
    }

    $("#cuil").keyup(function () {
        cuilNoRepetido();
        if($("#cuil").val().length == 11){
            let acumulado = 0;
            let digitos = $("#cuil").val().split('');
            let digito = parseInt(digitos.pop());
        
            for (let i = 0; i < digitos.length; i++) {
                acumulado += digitos[9 - i] * (2 + (i % 6));
            }
        
            let verif = 11 - (acumulado % 11);
            if (verif === 11) {
                verif = 0;
            } else if (verif === 10) {
                verif = 9;
            }
            if (!(digito === verif)) {
                cuilInvalido();
            } else {

                $.ajax({
                    method: "POST",
                    url: "Cuil.VerificaRepetido.php",
                    data: {cuil: $("#cuil").val()},
                }).done(function (result) {
                   
                    if (result == "NoEncontrado") {
                       cuilNoRepetido();
                       cuilValido();
                    }else{
                        cuilValido();
                        cuilRepetido();
                    }
                });

        }}else{

            cuilInvalido();
        }
    });

});


function cuilInvalido() {
    document.getElementById("confirmar").disabled = true;
    $('#error_comprobante').show();
    $("#cuil").addClass('is-invalid');
}

function cuilRepetido() {
    document.getElementById("confirmar").disabled = true;
    $('#error_repetido').show();
    $("#cuil").addClass('is-invalid');
}

function cuilNoRepetido() {
    document.getElementById("confirmar").disabled = false;
    $('#error_repetido').hide();
    $("#cuil").removeClass('is-invalid');
}

function cuilValido() {
    document.getElementById("confirmar").disabled = false;
    $('#error_comprobante').hide();
    $("#cuil").removeClass('is-invalid');
}


