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

<input type="submit" class="btn btn-success" value="Confirmar" />
<a href="DestinoArea.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>