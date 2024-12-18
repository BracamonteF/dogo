<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_SALIDAS);

$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMoviles = new \Mappers\DestinoMovil();
$MapperDestinos = new \Mappers\Destino();

$ArrayFindAllAgentes = $MapperAgentes->findBusqueda("");
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles("");
$ArrayFindAllAreas = $MapperDestinos->findDescripcionCompletaAreas("");
$ArrayFindAllDelegaciones = $MapperDestinos->findDescripcionCompletaDelegacion("");
$ArrayFindAllExternos = $MapperDestinos->findDescripcionCompletaExterno("");
$ArrayFindAllObras = $MapperDestinos->findDescripcionCompletaObras("");
$ArrayFindAllDistritos = $MapperDestinos->findDescripcionCompletaDistritos("");

$salida = array();
$transportistas = array();

foreach ($ArrayFindAllDistritos as $Distrito) {
    $salida[] =  array("id" => $Distrito["distrito"], "label" => $Distrito["descripcioncompleta"]);
}
foreach ($ArrayFindAllAreas as $Area) {
    $salida[] =  array("id" => $Area["id"], "label" => $Area["descripcioncompleta"]);
}
foreach ($ArrayFindAllDelegaciones as $Delegacion) {
    $salida[] =  array("id" => $Delegacion["id"], "label" => $Delegacion["descripcioncompleta"]);
}
foreach ($ArrayFindAllExternos as $Externo) {
    $salida[] =  array("id" => $Externo["id"], "label" => $Externo["descripcioncompleta"]);
}
foreach ($ArrayFindAllAgentes as $Agente) {
    $salida[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
    $transportistas[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
}
foreach ($ArrayFindAllMoviles as $Movil) {
    $salida[] =  array("id" => $Movil["id"], "label" => $Movil["descripcioncompleta"]);
}
foreach ($ArrayFindAllObras as $Obra) {
    $salida[] =  array("id" => $Obra["id"], "label" => $Obra["descripcioncompleta"]);
}
$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_salida = 1");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);

$MapperDepositos = new \Mappers\Deposito();
$ArrayFindAll = $MapperDepositos->findAll(" WHERE fk_distrito = " . $_SESSION['distrito']);
$ColeccionDepositos = new \Modelo\DepositoColeccion($ArrayFindAll);


?>

<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>

<input type="hidden" name="id" id="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">

<div class="form-row">
    <div class="form-group col-md-1">
        <label for="habilitado">En transito</label>
        <!-- Campo oculto para garantizar que siempre se envíe un valor -->
        <div>
            <input type="hidden" name="transito" value="NO">
            <!-- Checkbox que actualiza el valor del campo 'habilitado' cuando está marcado -->
            <input type="checkbox" id="transito" name="transito" value="SI" checked data-toggle="toggle" data-size="m" data-onstyle="success" data-on="Si" data-off="No" onchange="visibilidadTransportista();">
        </div>
    </div>
    <div class="form-group col-md-11">
        <label for="combobox3">Transportista</label>
        <select id="combobox3" name="transportista" class="form-control" aria-describedby="proveedorHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <?php foreach ($transportistas as $transportista) { ?>
                <option value="<?= $transportista["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getDestino() == $transportista["id"])) echo "selected"; ?>><?= $transportista["label"]; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group col-md-12">
        <label for="fk_deposito">Deposito Origen</label>
        <div class="ui-widget">
            <select id="fk_deposito" name="fk_deposito" class="form-control" aria-describedby="depositoHelp" required>
                <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>

                    <option value="<?= $Deposito->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_deposito() == $Deposito->getId())) echo "selected"; ?>><?php if ($Deposito->getCombustible() == "SI") echo $Deposito->getLegajo() . " - " ?><?= $Deposito->getDescripcion(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-4">
        <label for="combobox">Tipo de Comprobante</label>
        <div class="ui-widget">
            <select id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" aria-describedby="emailHelp" required onchange="comprobarComprobante();">
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionTiposComprobante->getColeccion() as $TipoComprobante) { ?>
                    <?php if ($TipoComprobante->getDescripcion() != 'Vale de GasOil' && $TipoComprobante->getDescripcion() != 'Vale de Nafta') { ?>
                        <option value="<?= $TipoComprobante->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFkTipoComprobante() == $TipoComprobante->getId())) echo "selected"; ?>><?= $TipoComprobante->getDescripcion(); ?></option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="form-group col-md-4">
        <label id="label_numero_comprobante" for="numero_comprobante">Nº de Comprobante</label>
        <input id="numero_comprobante" type="number" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNumero_comprobante()) : null; ?>" onchange="comprobarComprobante();" />
        <!--<p class="alert alert-danger">TODO CERO : BUSCAR LOS DATOS DE LA SOLICITUD, PARA IDENTIFICAR SI YA FUE CARGADA ANTERIORMENTE, Y SI YA HUBO SALIDAS. POSIBLES TABLAS: MOVIMIENTO_ENTRADA (Todos los articulos pedidos) y MOVIMIENTO_SALIDA (Articulos ya entregados). En ambos casos, JOIN ARTICULO_MOVIMIENTO.</p>
-->
    </div>

    <div class="form-group col-md-4">
        <label for="fecha_movimiento">Fecha de Comprobante</label>
        <div class="ui-widget">
            <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getFecha_movimiento()) : date('Y-m-d', time()); ?>" onblur="comprobarComprobante(); <?php if (isset($ObjetoCreado)) {
                                                                                                                                                                                                                                                            echo ('verificarFecha(1)');
                                                                                                                                                                                                                                                        } ?>" />
        </div>
    </div>
</div>

<span id="error_comprobante" class="text-danger">Número de comprobante repetido</span>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="Tipo_comprobante_asociado">Tipo de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="text" name="Tipo_comprobante_asociado" class="form-control" id="Tipo_comprobante_asociado" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getTipo_comprobante_asociado()) : null; ?>" readonly />
        </div>
    </div>

    <div class="form-group col-md-4">
        <label for="Numero_comprobante_asociado">Nº de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="number" name="Numero_comprobante_asociado" class="form-control" id="Numero_comprobante_asociado" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getNumero_comprobante_asociado() : null; ?>" />
        </div>
    </div>

    <div class="form-group col-md-4">
        <label for="Fecha_comprobante_asociado">Fecha de Comprobante Asociado</label>
        <div class="ui-widget">
            <input type="date" name="Fecha_comprobante_asociado" class="form-control" id="Fecha_comprobante_asociado" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_comprobante_asociado(), 0, 10)) : date('Y-m-d', time()); ?>" />
        </div>
    </div>
</div>
<div class="form-row">

    <div class="form-group col-md-6">
        <label for="combobox">Solicitante</label>
        <select id="combobox" name="fk_solicitante" class="form-control" aria-describedby="proveedorHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <?php foreach ($salida as $solicitante) { ?>
                <option value="<?= $solicitante["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFkSolicitante() == $solicitante["id"])) echo "selected"; ?>><?= $solicitante["label"]; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="combobox2">Destinatario</label>
        <select id="combobox2" name="fk_destino" class="form-control" aria-describedby="proveedorHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <?php foreach ($salida as $destinatario) { ?>
                <option value="<?= $destinatario["id"]; ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getDestino() == $destinatario["id"])) echo "selected"; ?>><?= $destinatario["label"]; ?></option>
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
    <table id="tblResumen" class="table table-striped table-hover table-responsive table-sm btn-lg">
        <thead>
            <tr>
                <th colspan="7">Detalle de Art&iacute;culos cargados</th>
            </tr>
            <tr>
                <th class="col-md-6">Art&iacute;culo</th>
                <th style="width: 8%">Ubicaci&oacute;n</th>
                <th>Cantidad</th>
                <th class="col-md-2">Precio Unitario</th>
                <th class="col-md-1">stock</th>
                <th class="col-md-1">total</th>
                <th class="col-md-1" style="text-align: center;">Opciones</th>
            </tr>
        </thead>
        <tbody id="tBody">
        </tbody>
        <tfoot id="tFoot">
            <tr>
                <td colspan="5" style="text-align: right;">Total del Comprobante</td>
                <td><input id="totalComp" name="derivado_total_comprobante" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getTotal_comprobante()) : null; ?>" required readonly /></td>
            </tr>
        </tfoot>
    </table>
</div>