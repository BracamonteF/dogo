<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

// @todo 11/12/2022 Hacer los 2 Combobox a continuación. No usar AJAX, en principio no es data que deban manejar desde depósito.
// @todo 11/12/2022 Hacer buscador de Destinos SEGÚN DISTRITO. 
// @todo 11/12/2022 Hacer buscador de Solicitantes que incluya agentes / áreas según distrito, y otros Distritos.

//FALTATESSSSSS------------------------------------//////

// @todo 11/12/2022 Revisar cuales son los tipos de Comprobantes de Salida (qué documentos usan, Cisterna, Vale) de Combustible, crearlos en el ABM y recuperar valores de la BD Manualmente para el SELECT.
// -- NO MODIFICAR ABM TIPOS DE COMPROBANTE POR EL MOMENTO. A FUTURO SE PUEDE INCLUIR TIPO ADICIONAL (Entrada, Salida, E/S, Combustible) y modificar el ABM. NO ES PRIORITARIO.
// @todo 11/12/2022 Verificar si el comprobante ya ha sido cargado para evitar errores de tipeo. Para ello:
// -- Revisar ejemplo de búsqueda en Vista/Entrada.Agregar.php y gui/Entrada.VerificaComprobante.js
// -- Mantener el botón Submit desactivado caso la verificación falle, y mostrar un alert danger caso sea un comprobante inválido.
// -- CORROBORAR claves UNIQUE. Ej.: la numeración es única independiente del año o del distrito?
// 

$MapperDistritoArticulo = new \Mappers\DistritoArticulo();
$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMoviles = new \Mappers\DestinoMovil();
$MapperDestinos = new \Mappers\Destino();

$ArrayFindAllAgentes = $MapperAgentes->findBusqueda("");
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles("");
$ArrayFindAllAreas = $MapperDestinos->findDescripcionCompletaAreas("");
$ArrayFindAllObras = $MapperDestinos->findDescripcionCompletaObras("");
$ArrayFindAllDistritos = $MapperDestinos->findDescripcionCompletaDistritos("");

$solicitantes = array();
$moviles = array();

foreach ($ArrayFindAllDistritos as $Distrito) {
    $solicitantes[] =  array("id" => $Distrito["id"], "label" => $Distrito["descripcioncompleta"]);
}
foreach ($ArrayFindAllAreas as $Area) {
    $solicitantes[] =  array("id" => $Area["id"], "label" => $Area["descripcioncompleta"]);
}
foreach ($ArrayFindAllAgentes as $Agente) {
    $solicitantes[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
}
foreach ($ArrayFindAllMoviles as $Movil) {
    $moviles[] =  array("id" => $Movil["id"], "label" => $Movil["descripcioncompleta"]);
}

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_salida = 1 ");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);

$Gasoil = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], 1);
$Nafta = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], 108);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/SalidaCombustible.VerificaComprobante.js"></script>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida de Combustible</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-fuel-pump"> </i> Salida Combustible
                </h5>
            </div>
            <div class="card-body">
                <h5>Datos del Comprobante</h5>
                <form action="SalidaCombustible.Agregar.Procesar.php" method="post">
                    <?php include_once 'SalidaCombustible.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    </div>
    <script>
        var stock = document.getElementById('stock_gasoil').value;
        if (document.getElementById('fk_articulo').value === "108")
            stock = document.getElementById('stock_nafta').value;
        $("#stock").val(stock);
        $('#btnConfirmar').hide();
        $('#error_comprobante').hide();
        $('#error_stock').hide();

        function cambioDeVale(event) {
            console.log("dsadas");
            const selectedOption = event.target.value;
            var stock = document.getElementById('stock_gasoil').value;
            if (selectedOption === "108")
                stock = document.getElementById('stock_nafta').value;
            $("#stock").val(stock);
        }

        function comprobarStock() {
            var litros_a_sacar = $('#cantidad').val();
            var litros_disponibles = $('#stock').val();

            var submitBtn = document.getElementById("btnConfirmar");
            var errorStocks = document.getElementById("error_stock");

            errorStocks.style.display = "none";
            submitBtn.disabled = false;

            $('#stock').removeClass('is-invalid');
            $('#cantidad').removeClass('is-invalid');
            if (litros_a_sacar*1 > litros_disponibles*1) {
                $('#stock').addClass('is-invalid');
                $('#cantidad').addClass('is-invalid');
                submitBtn.disabled = true;
                errorStocks.style.display = "inline";
            }
        }
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>