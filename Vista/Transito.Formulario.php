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

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="fk_entrada_transito">Entrada en Transito</label>
        <div class="ui-widget">
        <input type="hidden" id="id" name="id" class="form-control" aria-describedby="id" required >
            <select id="fk_entrada_transito" name="fk_entrada_transito" class="form-control" aria-describedby="fk_entrada_transito" required onchange="cargarArticulos(this.value, <?php echo (int)$_SESSION['distrito']; ?>);">
                <?php foreach ($ColeccionSalidasTransito->getColeccion() as $SalidaTransito) { ?>
                    <option value="<?= $SalidaTransito->getId() ?>"><?= date("d/m/Y", strtotime(substr($SalidaTransito->getFecha_movimiento(), 0, 10))) . " - Movimiento: " . $SalidaTransito->getId() . " - Destino: " . $SalidaTransito->getNombre_destino(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
    <label for="fk_deposito">Deposito</label>
        <div class="ui-widget">
            <select id="fk_deposito" name="fk_deposito" class="form-control" aria-describedby="fk_deposito" required>
                <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>
                    <option value="<?= $Deposito->getId() ?>"> <?php if ($Deposito->getCombustible() == "SI") echo $Deposito->getLegajo() . " - " ?><?= $Deposito->getDescripcion()?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-2">
        <label for="fecha">Fecha de Ingreso</label>
        <div class="ui-widget">
            <input type="text" name="fecha" class="form-control" id="fecha" value="" required disabled/>
            <input type="hidden" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="" required />
        </div>
    </div> 
    <div class="form-group col-md-5">
        <label for="fk_distrito_origen">Origen</label>
        <input id="fk_distrito_origen" type="hidden" name="fk_distrito_origen" class="form-control" aria-describedby="fk_depositoHelp" value="" required/>
        <input id="distrito_origen" type="text" name="distrito_origen" class="form-control" aria-describedby="deposito_origennHelp" value="" required disabled/>
    </div> 
    <div class="form-group col-md-3">
        <label for="tipo_comprobante">Tipo de Comprobante</label>
        <div class="ui-widget">
        <input type="hidden" id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" value="" required />
            <select id="tipo_comprobante" name="tipo_comprobante" class="form-control" aria-describedby="emailHelp" required disabled>
                <?php foreach ($ColeccionTiposComprobante->getColeccion() as $TipoComprobante) { ?>
                    <option value="<?= $TipoComprobante->getId() ?>"><?= $TipoComprobante->getDescripcion(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-2">
        <label for="numero">N&uacute;mero del Comprobante</label>
        <input id="numero_comprobante" type="hidden" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" value="" required />
        <input id="numero" type="number" name="numero" class="form-control" aria-describedby="numeroHelp" value="" required disabled/>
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
            </tr>
        </thead>
        <tbody id="tBody">
        </tbody>
        <tfoot id="tFoot">
            <tr>
                <td colspan="8" style="text-align: right;"><b>Total Comprobante</b></td>
                <td><input id="totalComp" name="derivado_total_comprobante" value="" required readonly /></td>
            </tr>
        </tfoot>
    </table>
</div>