<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_ENTRADAS); 

$MapperProveedores = new \Mappers\Proveedor();
$ArrayFindAll = $MapperProveedores->findAll();
$ColeccionProveedores = new \Modelo\ProveedorColeccion($ArrayFindAll);

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_entrada = 1 ");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);


$MapperDepositos = new \Mappers\Deposito();
$ArrayFindAll = $MapperDepositos->findAll(" WHERE fk_distrito = ".$_SESSION['distrito']);
$ColeccionDepositos = new \Modelo\DepositoColeccion($ArrayFindAll);
?>

<input type="hidden" name="id" id="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">

<div class="form-row">
    <div class="form-group col-md-8">
        <label for="combobox">Proveedor</label>
        <div class="ui-widget">
            <select id="combobox" name="fk_proveedor" class="form-control" aria-describedby="proveedorHelp" required onfocus="autocomplete" onchange="comprobarComprobante();">
                <?php foreach ($ColeccionProveedores->getColeccion() as $Proveedor) { ?>
                    <option value="<?= $Proveedor->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_proveedor() == $Proveedor->getId())) echo "selected"; ?>><?= $Proveedor; ?></option>
                <?php } ?>
            </select>
            <small aria-label="proveedorHelp"><i class="bi bi-exclamation-diamond text-warning"> </i> Si el proveedor no se encuentra en el listado, ingrese a <a href="Proveedor.Agregar.php" target="_blank">este enlace para agregarlo</a>.</small>
        </div>
    </div>
    <div class="form-group col-md-4">
        <label for="fecha_movimiento">Fecha de Ingreso</label>
        <div class="ui-widget">
            <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" onchange="comprobarComprobante();"/>
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="fk_deposito">Deposito</label>
        <div class="ui-widget">
            <select id="fk_deposito" name="fk_deposito" class="form-control" aria-describedby="depositoHelp" required>
                <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>
                   
                    <option value="<?= $Deposito->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_deposito() == $Deposito->getId())) echo "selected"; ?>><?php if ($Deposito->getCombustible() == "SI") echo $Deposito->getLegajo() . " - " ?><?= $Deposito->getDescripcion(); ?></option>
                <?php } ?>
            </select>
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

    <div class="form-group col-md-2">
        <label for="numero_orden_compra">Nº Orden de Compra</label>
        <input type="text" id="numero_orden_compra" name="numero_orden_compra" class="form-control" aria-describedby="numeroOrdenComprasHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNumero_orden_compra()) : null; ?>"/>
    </div>
    <div class="form-group col-md-2">
        <label for="anio_orden_compra">Año Orden de Compra</label>
        <input type="text" id="anio_orden_compra" name="anio_orden_compra" class="form-control" aria-describedby="anioOrdenCompraHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getAnio_orden_compra()) : null; ?>"/>
    </div>
</div>

<span id="error_comprobante" class="text-danger">N&uacute;mero de comprobante repetido</span>
<hr />
<div class="form-row" id="tablaArticulos">
    <div class="form-group col">
        <label for="Combobox">
            <h5><b>2. <?= isset($ObjetoCreado) ? 'Articulos' : 'Buscar Art&iacute;culos'; ?></b></h5>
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
                <th colspan="10">Detalle de Art&iacute;culos cargados</th>
            </tr>
            <tr>
                <th class="col-md-6">Art&iacute;culo</th>
                <th style="width: 4%">Zona</th>
                <th style="width: 6%">Estanter&iacute;a</th>
                <th style="width: 4%">Estante</th>
                <th style="width: 6%">Posici&oacute;n</th>
                <th style="width: 10%">Cantidad</th>
                <th style="width: 12%">Precio Unitario</th>
                <th style="width: 12%">Stock</th>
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
