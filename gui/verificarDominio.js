$(document).ready(function () {
    dominioNoRepetido();

    $("#dominio").blur(function () {
        
        dominioNoRepetido();
        $.ajax({
            method: "POST",
            url: "Dominio.VerificaRepetido.php",
            data: { dominio: $("#dominio").val() },
        }).done(function (result) {

            if (result == "NoEncontrado") {
                dominioNoRepetido();
            } else {
                dominioRepetido();
            }
        });

    })
});

    function dominioRepetido() {
        document.getElementById("confirmar").disabled = true;
        $('#error_dominio_repetido').show();
        $("#dominio").addClass('is-invalid');
    }

    function dominioNoRepetido() {
        document.getElementById("confirmar").disabled = false;
        $('#error_dominio_repetido').hide();
        $("#dominio").removeClass('is-invalid');
    }


