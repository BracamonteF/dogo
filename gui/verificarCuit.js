$(document).ready(function () {
    cuitValido();
});

function verifyCuit() {
    var cuit = $("#cuit").val();
    if (cuit.length !== 11) {
        cuitInvalido();
    }

    let acumulado = 0;
    let digitos = cuit.split('');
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
        cuitInvalido();
    } else {
        cuitValido();
    }
}

function cuitInvalido() {
    document.getElementById("confirmar").disabled = true;
    $('#error_comprobante').show();
}

function cuitValido() {
    document.getElementById("confirmar").disabled = false;
    $('#error_comprobante').hide();
}
