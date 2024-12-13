<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_ENTRADAS);

$MapperProveedores = new \Mappers\Proveedor();
$ArrayFindAll = $MapperProveedores->findAll();
$ColeccionProveedores = new \Modelo\ProveedorColeccion($ArrayFindAll);

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_entrada = 1 ");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);


$MapperDepositos = new \Mappers\Deposito();
$ArrayFindAll = $MapperDepositos->findAll(" WHERE fk_distrito = " . $_SESSION['distrito']);
$ColeccionDepositos = new \Modelo\DepositoColeccion($ArrayFindAll);

$MapperSalidas = new \Mappers\MovimientoSalida();
$ArrayFindAll = $MapperSalidas->findAllTransito($_SESSION['distrito']);
$ColeccionSalidasTransito = new \Modelo\MovimientoSalidaColeccion($ArrayFindAll);

?>

<input type="hidden" name="id" id="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="fk_entrada_transito">Entrada en Transito</label>
        <div class="ui-widget">
            <select id="fk_entrada_transito" name="fk_entrada_transito" class="form-control" aria-describedby="fk_entrada_transito" required onchange="cargarArticulos(this.value);">
                <?php foreach ($ColeccionSalidasTransito->getColeccion() as $SalidaTransito) { ?>
                    <option value="<?= $SalidaTransito->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_deposito() == $SalidaTransito->getId())) echo "selected"; ?>><?= date("d/m/Y", strtotime(substr($SalidaTransito->getFecha_movimiento(), 0, 10))) . " - Movimiento: " . $SalidaTransito->getId() . " - Destino: " . $SalidaTransito->getNombre(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-2">
        <label for="fecha_movimiento">Fecha de Ingreso</label>
        <div class="ui-widget">
            <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" onchange="comprobarComprobante();" />
        </div>
    </div>
    <div class="form-group col-md-5">
        <label for="fk_deposito">Deposito</label>
        <input id="fk_deposito" type="number" name="fk_deposito" class="form-control" aria-describedby="fk_depositoHelp" value="<?= $EntradaTransito->getFk_deposito() ?>" />
    </div>
</div>
<div class="form-group col-md-3">
    <label for="fk_tipo_comprobante">Tipo de Comprobante</label>
    <div class="ui-widget">
        <select id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" aria-describedby="emailHelp" required onchange="comprobarComprobante();">
            <?php foreach ($ColeccionTiposComprobante->getColeccion() as $TipoComprobante) { ?>
                <option value="<?= $TipoComprobante->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_tipo_comprobante() == $TipoComprobante->getId())) echo "selected"; ?>><?= $TipoComprobante->getDescripcion(); ?></option>
            <?php } ?>
        </select>
    </div>
</div>
<div class="form-group col-md-2">
    <label for="numero_comprobante">N&uacute;mero del Comprobante</label>
    <input id="numero_comprobante" type="number" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNumero_comprobante()) : null; ?>" onchange="comprobarComprobante();" />
</div>
</div>
<span id="error_comprobante" class="text-danger">N&uacute;mero de comprobante repetido</span>
<hr />
<div class="form-row" id="tablaArticulos">
    <div class="form-group col">
        <label for="Combobox">
            <h5><b>2. Articulos</b></h5>
        </label>
    </div>
    <table class="table table-striped table-hover table-responsive table-sm btn-lg">
        <thead>
            <tr>
                <th colspan="10">Detalle de Art&iacute;culos cargados</th>
            </tr>
            <tr>
                <th class="col-md-6">Art&iacute;culo</th>
                <th style="width: 8%">Zona</th>
                <th style="width: 8%">Estanter&iacute;a</th>
                <th style="width: 8%">Estante</th>
                <th style="width: 8%">Posici&oacute;n</th>
                <th>Cantidad</th>
                <th style="width: 15%">Precio Unitario</th>
                <th>Stock</th>
                <th>Subtotal</th>
                <th style="width: 10%; text-align: center;">Opciones</th>
            </tr>
        </thead>
        <tbody id="tBody">
        </tbody>
        <tfoot id="tFoot">
            <tr>
                <td colspan="8" style="text-align: right;"><b>Total Comprobante</b></td>
                <td><input id="totalComp" name="derivado_total_comprobante" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getTotal_comprobante()) : null; ?>" required readonly /></td>
            </tr>
        </tfoot>
    </table>
</div>