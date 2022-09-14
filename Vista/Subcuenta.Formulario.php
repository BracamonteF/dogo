<?php
$MapperCuenta = new \Mappers\Cuenta();
$ArrayFindAllCuenta = $MapperCuenta->findAll();
$ColeccionCuenta = new \Modelo\CuentaColeccion($ArrayFindAllCuenta);
?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-group">
    <div class="ui-widget">
        <label for="cuenta">Cuenta</label>
        <select id="combobox" name="fk_cuenta" id="fk_cuenta" class="form-control" required>
            <?php foreach ($ColeccionCuenta->getColeccion() as $ItemCuenta) { ?>
                <option value="<?= $ItemCuenta->getId() ?>" <?php if(isset($ObjetoCreado) && ($ObjetoCreado->getFk_cuenta() == $ItemCuenta->getId())) echo "selected"; ?>>
                    <?= $ItemCuenta; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <label for="descripcion">Descripci&oacute;n</label>
    <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDescripcion() : null; ?>" required>
    <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>-->

</div>

<input type="submit" class="btn btn-success" value="Confirmar" />
<a href="Subcuenta.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>