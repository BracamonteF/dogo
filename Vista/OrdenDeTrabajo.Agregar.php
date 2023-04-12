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
foreach($ArrayFindAllObras as $Obra) {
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
                    <i class="bi bi-arrow-left-right"> </i> Orden de Trabajo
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

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">N&uacute;mero de la Solicitud</label>
                            <input id="numero_comprobante" type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNumero_comprobante()) : null; ?>" />
                            <!--<p class="alert alert-danger">TODO CERO : BUSCAR LOS DATOS DE LA SOLICITUD, PARA IDENTIFICAR SI YA FUE CARGADA ANTERIORMENTE, Y SI YA HUBO SALIDAS. POSIBLES TABLAS: MOVIMIENTO_ENTRADA (Todos los articulos pedidos) y MOVIMIENTO_SALIDA (Articulos ya entregados). En ambos casos, JOIN ARTICULO_MOVIMIENTO.</p>
-->
                        </div>
                        <div class="form-group col-md-4">
                            <label for="combobox">Solicitante</label>
                            <select id="combobox" name="fk_solicitante" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($solicitantes as $solicitante) { ?>
                                    <option value="<?= $solicitante["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $solicitante["id"])) echo "selected"; ?>><?= $solicitante["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="combobox2">Destinatario</label>
                            <select id="combobox2" name="fk_destino" class="form-control" aria-describedby="proveedorHelp" required>
                                <?php foreach ($destinos as $destinatario) { ?>
                                    <option value="<?= $destinatario["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getId() == $destinatario["id"])) echo "selected"; ?>><?= $destinatario["label"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="combobox">Tipo de Comprobante</label>
                            <div class="ui-widget">
                                <select id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" aria-describedby="emailHelp" required onchange="verificaDatosComprobante();">
                                    <?php foreach ($ColeccionTiposComprobante->getColeccion() as $TipoComprobante) { ?>
                                        <option value="<?= $TipoComprobante->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFkTipoComprobante() == $TipoComprobante->getId())) echo "selected"; ?>><?= $TipoComprobante->getDescripcion(); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="combobox">Fecha de la Solicitud</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
                            </div>
                        </div>
                    </div>

                    <h5>Articulos</h5>
                    <!--<p class="alert alert-danger">Ac&aacute; se puede hacer algo bien grosso: Si la Solicitud de Elementos fue cargada en el Ingreso de los Elementos, se pueden cargar los Art&iacute;culos que fueron ingresados y que a&uacute;n no hayan sido entregados, o se puede filtrar la colecci&oacute;n del Combo. Distintas posibilidades.</p>
-->
                    <div class="form-row">

                        <div class="form-group col">
                            <label for="fk_articulo"></label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el art&iacute;culo no se encuentra en el listado, ingrese a <a href="Articulo.Agregar.php" target="_blank">este enlace para agregar el art&iacute;culo</a>.</small>
                            </div>
                        </div>
                        <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                            <thead>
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
                                    <td><input id="totalComp" name="derivado_total_comprobante" required readonly /></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--<script>
        $('#tablaArticulos').hide();
    </script>-->
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>