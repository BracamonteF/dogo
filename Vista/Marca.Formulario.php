<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR);
?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
    <a href="Marca.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>
</div>