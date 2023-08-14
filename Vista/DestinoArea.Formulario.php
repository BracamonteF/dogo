<?php 
/** @var \Modelo\Destino $ObjetoCreado */
$ObjetoCreado = isset($ObjetoCreado) ? $ObjetoCreado : null;
?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="tipo" value="<?= \Modelo\Destino::SUBTIPO_DESTINO_AREA; ?>">

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="descripcion">Descripcion</label>
        <input type="text" name="descripcion" class="form-control" id="descripcion" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDescripcion() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="DestinoArea.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>
