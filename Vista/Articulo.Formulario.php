<?php
$MapperCuenta = new \Mappers\Cuenta();
$ArrayFindAllCuenta = $MapperCuenta->findAll();
$ColeccionCuenta = new \Modelo\CuentaColeccion($ArrayFindAllCuenta);

$MapperSubcuenta = new \Mappers\Subcuenta();
$ArrayFindAllSubcuenta = $MapperSubcuenta->findAll();
$ColeccionSubcuenta = new \Modelo\SubcuentaColeccion($ArrayFindAllSubcuenta);

$MapperUnidadMedida = new \Mappers\UnidadMedida();
$ArrayFindAllUnidadMedida = $MapperUnidadMedida->findAll();
$ColeccionUnidadMedida = new \Modelo\UnidadMedidaColeccion($ArrayFindAllUnidadMedida);

?>

<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-row">
    <?php if(!isset($ObjetoCreado)) {         ?>
    <div class="form-group col-md-4">
        <label for="codigo_barra">C&oacute;digo de barras</label>
        <input type="text" name="codigo_barra" class="form-control" id="codigo_barra" aria-describedby="barrasHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getFk_codigoBarra()) : null; ?>" >
        <small id="barrasHelp" class="form-text text-muted">Haga click en el campo y utilice el lector de codigo de barras.</small>
    </div>
    <?php }?>
    <div class="form-group col-md-8">
        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="combobox">Cuenta</label>
        <div class="ui-widget">
            <select id="combobox" name="fk_cuenta" class="form-control" aria-describedby="emailHelp" required>
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionCuenta->getColeccion() as $ItemCuenta) { ?>
                    <option value="<?= $ItemCuenta->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_cuenta() == $ItemCuenta->getId())) echo "selected"; ?>><?= $ItemCuenta; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-6">
        <label for="combobox">Subcuenta</label>
        <div class="ui-widget">
            <select id="combobox2" name="fk_subcuenta" class="form-control" aria-describedby="emailHelp" required>
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionSubcuenta->getColeccion() as $ItemSubcuenta) { ?>
                    <option value="<?= $ItemSubcuenta->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_subcuenta() == $ItemSubcuenta->getId())) echo "selected"; ?>><?= $ItemSubcuenta; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="combobox">Unidad de medida</label>
        <div class="ui-widget">
            <select id="combobox3" name="fk_unidad_medida" class="form-control" aria-describedby="emailHelp" required>
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionUnidadMedida->getColeccion() as $ItemUnidadMedida) { ?>
                    <option value="<?= $ItemUnidadMedida->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_unidadMedida() == $ItemUnidadMedida->getId())) echo "selected"; ?>><?= $ItemUnidadMedida; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-8">
        <label for="ubicacion">Ubicaci&oacute;n</label>
        <input type="text" name="ubicacion" class="form-control" id="ubicacion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getUbicacion()) : null; ?>">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <div class="form-control" style="border: 0cm;">
            <input type="checkbox" name="numerado" id="numerado" <?php if (isset($ObjetoCreado)) echo $ObjetoCreado->getNumerado() ? "checked" : "" ?>>
            <label for="numerado">Numerado</label>
        </div>
        <div class="form-control" style="border: 0cm; padding-top: 0cm;">
            <input type="checkbox" name="resumen" id="resumen" <?php if (isset($ObjetoCreado)) echo ($ObjetoCreado->getResumen()) ? "checked" : "" ?>>
            <label for="resumen">Resumen</label>
        </div>
    </div>
</div>

<script>
    $("#codigo_barra").focus();
</script>

<div class="form-row">
    <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
    <a href="Articulo.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
</div>