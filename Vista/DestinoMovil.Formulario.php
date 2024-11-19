<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<?php

/** @var \Modelo\DestinoMovil $ObjetoCreado */
$ObjetoCreado = isset($ObjetoCreado) ? $ObjetoCreado : null;
?>
<script src="../gui/verificarDominio.js"></script>
<script src="../gui/verificarLegajo.js"></script>
<input type="hidden" name="id" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="fk_destino" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDestino() : null; ?>">


<div class="form-row">
    <div class="form-group col-md-12">
        <label for="dominio">Dominio</label>
        <input type="text" name="dominio" class="form-control" id="dominio" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDominio() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>
<span id="error_dominio_repetido" class="text-danger">Dominio ya cargado (duplicado)!</span>
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="legajo">Legajo</label>
        <input type="text" name="legajo" class="form-control" id="legajo" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getLegajo() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>
<span id="error_legajo_repetido" class="text-danger">Legajo ya cargado (duplicado)!</span>
<div class="form-row">
    <div class="form-group col-md-12">
        <!-- Campo oculto para garantizar que siempre se envíe un valor -->
        <input type="hidden" name="habilitado" value="NO">
        <!-- Checkbox que actualiza el valor del campo 'habilitado' cuando está marcado -->
        <input type="checkbox" id="habilitado" name="habilitado" value="SI" checked data-toggle="toggle" data-size="sm" data-onstyle="success" data-on="Si" data-off="No">
        <label for="habilitado">Habilitado</label>
    </div>
</div>

<input type="submit" id="confirmar" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="DestinoMovil.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>