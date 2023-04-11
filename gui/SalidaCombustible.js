function getVale() {
    return document.getElementById("tipo_vale").value;
}

function setArticulo(vale) {
    var valor
    if (vale == 1)
        valor = 1;
    if (vale == 2)
        valor = 108;
    document.getElementById("fk_articulo").value = valor;
}

function setTipoComprobante(vale) {
    var valor;
    if (vale == 1)
        valor = 4;
    if (vale == 2)
        valor = 5;
    document.getElementById("fk_tipo_comprobante").value = valor;
}

function cambiarVale() {
    var vale = getVale();
    setArticulo(vale);
    setTipoComprobante(vale);
}