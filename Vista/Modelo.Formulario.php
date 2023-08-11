<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR);

$MapperMarca = new \Mappers\Marca();
$ArrayFindAllMarca = $MapperMarca->findAll();
$ColeccionMarca = new \Modelo\MarcaColeccion($ArrayFindAllMarca);
?>

<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="combobox">Marca</label>
        <div class="ui-widget">
            <select id="combobox" name="fk_marca" class="form-control" aria-describedby="emailHelp">
                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                <?php foreach ($ColeccionMarca->getColeccion() as $ItemMarca) { ?>
                    <option value="<?= $ItemMarca->getId() ?>" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getFk_marca() == $ItemMarca->getId())) echo "selected"; ?>><?= $ItemMarca->getDescripcion(); ?></option>
                <?php } ?>
            </select>
            <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese la Marca. Ejemplos: Toyota, Xerox, etc.</small><br />
            <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si la Marca no se encuentra en el listado, ingrese a <a href="Marca.Agregar.php" target="_blank">este enlace para agregarlo</a>.</small>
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
    <input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
    <a href="Modelo.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>
</div>