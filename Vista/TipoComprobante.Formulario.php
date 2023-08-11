<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE); ?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-group">
  <label for="descripcion">Descripci&oacute;n</label>
  <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
  <div class="form-control" style="border: 0cm;">
    <input type="checkbox" name="es_entrada" id="es_entrada" <?php if (isset($ObjetoCreado)) echo $ObjetoCreado->getEsEntrada() ? "checked" : "" ?>>
    <label for="descripcion">Entrada</label>
  </div>
  <div class="form-control" style="border: 0cm; padding-top: 0cm;">
    <input type="checkbox" name="es_salida" id="es_salida" <?php if (isset($ObjetoCreado)) echo ($ObjetoCreado->getEsSalida()) ? "checked" : "" ?>>
    <label for="descripcion">Salida</label>
  </div>
</div>

<input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="TipoComprobante.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>