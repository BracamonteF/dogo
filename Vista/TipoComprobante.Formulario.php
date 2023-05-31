<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE); ?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<div class="form-group">
  <label for="descripcion">Descripci&oacute;n</label>
  <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getDescripcion()) : null; ?>" required>
  <div class="form-control" style="border: 0cm;">
    <input type="checkbox" name="es_entrada" id="es_entrada" <?php if(isset($ObjetoCreado)) echo $ObjetoCreado->getEsEntrada() ? "checked" : "" ?>>
    <label for="descripcion">Entrada</label>
  </div>
  <div class="form-control" style="border: 0cm; padding-top: 0cm;">
    <input type="checkbox" name="es_salida" id="es_salida" <?php if(isset($ObjetoCreado)) echo ($ObjetoCreado->getEsSalida()) ? "checked" : "" ?>>
    <label for="descripcion">Salida</label>
  </div>
</div>

<input type="submit" class="btn btn-success" value="Confirmar" />
<a href="TipoComprobante.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>