<?php 
/** @var \Modelo\DestinoMovil $ObjetoCreado */
$ObjetoCreado = isset($ObjetoCreado) ? $ObjetoCreado : null;
?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="fk_destino" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDestino() : null; ?>">


<div class="form-row">
    <div class="form-group col-md-12">
        <label for="dominio">Dominio</label>
        <input type="text" name="dominio" class="form-control" id="dominio" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDominio() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="legajo">Legajo</label>
        <input type="text" name="legajo" class="form-control" id="legajo" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getLegajo() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<input type="submit" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="DestinoMovil.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>
