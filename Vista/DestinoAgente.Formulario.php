<?php 
/** @var \Modelo\DestinoAgente $ObjetoCreado */
$ObjetoCreado = isset($ObjetoCreado) ? $ObjetoCreado : null;
?>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="fk_destino" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDestino() : null; ?>">

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="nombre">Nombre completo</label>
        <input type="text" name="nombre" class="form-control" id="nombre" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNombre()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="documento">Documento</label>
        <input type="number" name="documento" class="form-control" id="documento" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDocumento() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="legajo">Legajo</label>
        <input type="number" name="legajo" class="form-control" id="legajo" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getLegajo() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<input type="submit" class="btn btn-success" value="Confirmar" />
<a href="DestinoAgente.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>