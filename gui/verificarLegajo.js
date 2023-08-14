$(document).ready(function () {
    legajoNoRepetido();

    $("#legajo").blur(function () {
        legajoNoRepetido();
        $.ajax({
            method: "POST",
            url: "Legajo.VerificaRepetido.php",
            data: { legajo: $("#legajo").val() },
        }).done(function (result) {

            if (result == "NoEncontrado") {
                legajoNoRepetido();
            } else {
                legajoRepetido();
            }
        });
    });

});


function legajoRepetido() {
    document.getElementById("confirmar").disabled = true;
    $('#error_legajo_repetido').show();
    $("#legajo").addClass('is-invalid');
}

function legajoNoRepetido() {
    document.getElementById("confirmar").disabled = false;
    $('#error_legajo_repetido').hide();
    $("#legajo").removeClass('is-invalid');
}


