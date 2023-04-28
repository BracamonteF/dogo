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
                    <input type="hidden" id="stock_gasoil" name="stock_gasoil" value="<?= $Gasoil['derivado_stock']; ?>">
                    <input type="hidden" id="stock_nafta" name="stock_nafta" value="<?= $Nafta['derivado_stock']; ?>">

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Comprobante</label>
                            <div class="ui-widget">
                                <select id="fk_articulo" name="fk_articulo" class="form-control" onchange="cambioDeVale(event);" aria-describedby="emailHelp" required>
                                    <option value="1">Vale Gas Oil</option>
                                    <option value="108">Vale Nafta</option>
                                </select>
                                <input type="hidden" id="fk_tipo_comprobante" name="fk_tipo_comprobante" value="1312">
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">Nº de Comprobante</label>
                            <input id="numero_comprobante" type="number" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" onchange="verificaDatosComprobante();" />
                        </div>

                        <div class="form-group col-md-4">
                            <label for="combobox">Fecha de Comprobante</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Comprobante Asociado</label>
                            <div class="ui-widget">
                                <input type="text" name="fk_tipo_comprobante_asociado" class="form-control" id="fk_tipo_comprobante_asociado" value="Orden de Compra" readonly />
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="combobox">Nº de Comprobante Asociado</label>
                            <div class="ui-widget">
                                <input type="text" name="fk_tipo_comprobante_asociado" class="form-control" id="fk_tipo_comprobante_asociado" value="" />
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="combobox">Fecha de Comprobante Asociado</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_comprobante_asociado" class="form-control" id="fecha_comprobante_asociado" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>"  />
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Solicitante</label>
                            <select id="combobox" name="fk_solicitante" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($solicitantes as $solicitante) { ?>
                                    <option value="<?= $solicitante["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $solicitante["id"])) echo "selected"; ?>><?= $solicitante["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="fk_destino">M&oacute;vil de Destino</label>
                            <select id="combobox2" name="fk_destino" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($moviles as $destinatario) { ?>
                                    <option value="<?= $destinatario["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $destinatario["id"])) echo "selected"; ?>><?= $destinatario["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="cantidad">Cantidad de Litros</label>
                            <div class="ui-widget">
                                <input id="cantidad" name="cantidad" type="number" class="form-control" onfocus="this.value=''" required />
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="stock">Litros disponibles</label>
                            <div class="ui-widget">
                                <input id="stock" name="stock" type="number" class="form-control" readonly />
                            </div>
                        </div>
                    </div>
                    <span id="error_comprobante" class="text-danger">Número de comprobante repetido</span>
                    <input type="submit" id="btnConfirmar" class="btn btn-success" value="Confirmar" />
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

        function cambioDeVale(event) {
            console.log("dsadas");
            const selectedOption = event.target.value;
            var stock = document.getElementById('stock_gasoil').value;
            if (selectedOption === "108")
                stock = document.getElementById('stock_nafta').value;
            $("#stock").val(stock);
        }
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>