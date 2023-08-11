<?php 
/** @var \Modelo\DestinoAgente $ObjetoCreado */
$ObjetoCreado = isset($ObjetoCreado) ? $ObjetoCreado : null;
?>
<script src="../gui/verificarCuil.js"></script>
<input type="hidden" name="id" id="id_objeto" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getId() : null; ?>">
<input type="hidden" name="fk_destino" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDestino() : null; ?>">

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="nombre">Nombre completo</label>
        <input type="text" name="nombre" class="form-control" id="nombre" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($ObjetoCreado->getNombre()) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div id="contenedor_documento" class="form-group col-md-6">
        <label for="documento">Documento</label>
        <input type="number" name="documento" class="form-control" id="documento" aria-describedby="documentoHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getDocumento() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>

    <div id="contenedor_cuil" class="form-group col-md-6">
        <label for="cuil">CUIL</label>
        <input type="number" name="cuil" class="form-control" id="cuil" aria-describedby="cuilHelp"  value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getCuil() : null; ?>" required>
        <small id="cuilHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin guiones ni separadores.</small>
    </div>
</div>

<span id="error_comprobante" class="text-danger">Cuil inválido!</span>
<span id="error_repetido" class="text-danger">Cuil ya cargado (duplicado)!</span>

<div class="form-row">
    <div class="form-group col-md-12">
        <label for="legajo">Legajo</label>
        <input type="number" name="legajo" class="form-control" id="legajo" aria-describedby="cuitHelp" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getLegajo() : null; ?>" required>
        <small id="cuitHelp" class="form-text text-muted">Ingrese solo n&uacute;meros sin puntos ni separadores.</small>
    </div>
</div>

<input type="submit" id="confirmar" class="btn btn-lg btn-primary" value="Guardar" style="margin-right: 4; margin-left: 5;" />
<a href="DestinoAgente.Todo.php"><input id="cancelar" name="cancelar" type="button" class="btn btn-lg btn-outline-danger" value="Cancelar" /></a>


