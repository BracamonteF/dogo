<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$MapperArticulo = new \Mappers\Articulo();

?>

<input type="hidden" name="fk_articulo" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getFk_articulo() : null; ?>">
<div class="form-row">
    <div class="form-group col-md-8">
        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" readonly name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($MapperArticulo->findDescripcionCompleta($ObjetoCreado->getFk_articulo())[0]["descripcioncompleta"]) : null; ?>" required>
    </div>
    <div class="form-group col-md-4">
        <label for="ubicacion">Ubicaci&oacute;n</label>
        <input type="text" name="ubicacion" class="form-control" id="ubicacion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getUbicacion()) : null; ?>">
    </div>
</div>

<div class="form-row">
    <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
    <a href="Ubicacion.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
</div>
