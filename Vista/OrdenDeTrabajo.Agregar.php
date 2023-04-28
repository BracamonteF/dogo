<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMoviles = new \Mappers\DestinoMovil();
$MapperDestinos = new \Mappers\Destino();

$ArrayFindAllAgentes = $MapperAgentes->findBusqueda("");
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles("");
$ArrayFindAllAreas = $MapperDestinos->findDescripcionCompletaAreas("");
$ArrayFindAllObras = $MapperDestinos->findDescripcionCompletaObras("");
$ArrayFindAllDistritos = $MapperDestinos->findDescripcionCompletaDistritos("");

$solicitantes = array();
$destinos = array();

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
    $destinos[] =  array("id" => $Movil["id"], "label" => $Movil["descripcioncompleta"]);
}
foreach ($ArrayFindAllObras as $Obra) {
    $destinos[] =  array("id" => $Obra["id"], "label" => $Obra["descripcioncompleta"]);
}

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_salida = 1 ");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/MovimientoSalida.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Salida.VerificarComprobante.js"></script>

    <!--<script type="text/javascript" src="../gui/MovimientoSalida.FiltrarDestino.js"></script>-->
    <!--<script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script> -->

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ingreso de Elementos</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-tools"> </i> Orden de Trabajo
                </h5>
            </div>
            <div class="card-body">
                <!--<p class="alert alert-danger">
                    <b> -- IMPORTANTE, MUY IMPORTANTE : -- </b><br />
                    Se parte de la idea de que NO HAY n&uacute;meros de Solicitud iguales hechas por diferentes &aacute;reas. <br />
                    Es FUNDAMENTAL corroborar esto con Valeria CUANTO ANTES. <br />
                    Si hay distintas solicitudes con el mismo n&uacute;mero, para el To-Do CERO se debe chequear por la combinaci&oacute;n / clave UNIQUE (Ej.: anio + num + solicitante).
                </p>-->
                <h5>Informaci&oacute;n sobre la Solicitud</h5>
                <form action="SalidaBienes.Agregar.Procesar.php" method="post">

                    <input type="hidden" name="id" id="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
                    <input type="hidden" name="fk_tipo_comprobante" id="fk_tipo_comprobante" value="105">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Comprobante</label>
                            <div class="ui-widget">
                                <input type="text" name="fk_tipo_comprobante" class="form-control" id="fk_tipo_comprobante" value="Orden de Trabajo" readonly />
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">Nº de Comprobante</label>
                            <input id="numero_comprobante" type="number" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNumero_comprobante()) : null; ?>" onchange="verificaDatosComprobante();" />
                            <!--<p class="alert alert-danger">TODO CERO : BUSCAR LOS DATOS DE LA SOLICITUD, PARA IDENTIFICAR SI YA FUE CARGADA ANTERIORMENTE, Y SI YA HUBO SALIDAS. POSIBLES TABLAS: MOVIMIENTO_ENTRADA (Todos los articulos pedidos) y MOVIMIENTO_SALIDA (Articulos ya entregados). En ambos casos, JOIN ARTICULO_MOVIMIENTO.</p>
-->
                        </div>
                        <div class="form-group col-md-4">
                            <label for="fecha_movimiento">Fecha de Comprobante</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" onchange="verificaDatosComprobante();" />
                            </div>
                        </div>
                    </div>
                    <span id="error_comprobante" class="text-danger">Número de comprobante repetido</span>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Comprobante Asociado</label>
                            <div class="ui-widget">
                                <input type="text" name="fk_tipo_comprobante_asociado" class="form-control" id="fk_tipo_comprobante_asociado" value="Vale" readonly />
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
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="combobox">Solicitante</label>
                            <select id="combobox" name="fk_solicitante" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($solicitantes as $solicitante) { ?>
                                    <option value="<?= $solicitante["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $solicitante["id"])) echo "selected"; ?>><?= $solicitante["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="combobox2">Destinatario</label>
                            <select id="combobox2" name="fk_destino" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($destinos as $destinatario) { ?>
                                    <option value="<?= $destinatario["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $destinatario["id"])) echo "selected"; ?>><?= $destinatario["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    
                    <hr />
                    <div class="form-row" id="tablaArticulos">
                        <div class="form-group col">
                            <label for="fk_articulo">
                                <h5><b>2. <?= isset($ObjetoCreado) ? 'Articulos' : 'Buscar Articulos'; ?></b></h5>
                            </label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el art&iacute;culo no se encuentra en el listado, ingrese a <a href="Articulo.Agregar.php" target="_blank">este enlace para agregarlo</a>.</small>
                            </div>
                        </div>
                        <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                            <thead>
                                <tr>
                                    <th colspan="5">Detalle de Art&iacute;culos cargados</th>
                                </tr>
                                <tr>
                                    <th class="col-md-6">Articulo</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>stock</th>
                                    <th>total</th>
                                    <th style="width: 10%; text-align: center;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="tBody">
                            </tbody>
                            <tfoot id="tFoot">
                                <tr>
                                    <td colspan="4" style="text-align: right;">Total del Comprobante</td>
                                    <td><input id="totalComp" name="derivado_total_comprobante" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getTotal_comprobante()) : null; ?>" required readonly /></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('#tablaArticulos').hide();
        $('#error_comprobante').hide();
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>