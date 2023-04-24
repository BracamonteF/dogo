<?php
$MapperNomenclador = new \Mappers\Nomenclador();
$ArrayFindAllNomenclador = $MapperNomenclador->findAll();
$ColeccionNomenclador = new \Modelo\NomencladorColeccion($ArrayFindAllNomenclador);

$MapperUnidadMedida = new \Mappers\UnidadMedida();
$ArrayFindAllUnidadMedida = $MapperUnidadMedida->findAll();
$ColeccionUnidadMedida = new \Modelo\UnidadMedidaColeccion($ArrayFindAllUnidadMedida);

?>

<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="combobox">Nomenclador</label>
        <div class="ui-widget">
            <select id="combobox" name="fk_nomenclador" class="form-control" aria-describedby="emailHelp" required>
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionNomenclador->getColeccion() as $ItemNomenclador) { ?>
                    <option value="<?= $ItemNomenclador->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_nomenclador() == $ItemNomenclador->getId())) echo "selected"; ?>><?= $ItemNomenclador; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="combobox">Marca</label>
        <div class="ui-widget">
            <select id="combobox1" name="fk_marca" class="form-control" aria-describedby="emailHelp">
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionUnidadMedida->getColeccion() as $ItemUnidadMedida) { ?>
                    <option value="<?= $ItemUnidadMedida->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_unidadMedida() == $ItemUnidadMedida->getId())) echo "selected"; ?>><?= $ItemUnidadMedida; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-4">
        <label for="combobox">Modelo</label>
        <div class="ui-widget">
            <select id="combobox2" name="fk_modelo" class="form-control" aria-describedby="emailHelp">
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionUnidadMedida->getColeccion() as $ItemUnidadMedida) { ?>
                    <option value="<?= $ItemUnidadMedida->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_unidadMedida() == $ItemUnidadMedida->getId())) echo "selected"; ?>><?= $ItemUnidadMedida; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div class="form-group col-md-4">
        <label for="combobox">Unidad de medida</label>
        <div class="ui-widget">
            <select id="combobox3" name="fk_unidad_medida" class="form-control" aria-describedby="emailHelp">
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionUnidadMedida->getColeccion() as $ItemUnidadMedida) { ?>
                    <option value="<?= $ItemUnidadMedida->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_unidadMedida() == $ItemUnidadMedida->getId())) echo "selected"; ?>><?= $ItemUnidadMedida; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
<div class="form-row">
        <div class="form-group col-md-12">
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

    <div class="form-row">
        <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
        <a href="Articulo.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
    </div>